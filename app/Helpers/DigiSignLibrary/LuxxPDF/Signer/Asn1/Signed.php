<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id$
 */

use LuxxPDF_Signer_X509_Certificate as Certificate;
use LuxxPDF_Signer_X509_Format as Format;

/**
 * Abstract class for signed ASN.1 strucutres.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
abstract class LuxxPDF_Signer_Asn1_Signed
{
    /**
     * @var array
     */
    private $_verifyCache = [];

    /**
     * A callable that can be used to implement individual verification logic.
     *
     * @var null|callable
     */
    static public $verifyCallback;

    /**
     * Get the signature algorithm and parameter.
     *
     * @return array The first value holds the OID of the algorithm. The second value is the ASN.1 structure of the
     *               parameters.
     */
    abstract public function getSignatureAlgorithm();

    /**
     * Get the signature value.
     *
     * @param bool $hex
     * @return string
     */
    abstract public function getSignatureValue($hex = true);

    /**
     * Get the signed data.
     *
     * @return LuxxPDF_Core_Reader_FilePath|string
     */
    abstract public function getSignedData();

    /**
     * Verify the signed object.
     *
     * @param LuxxPDF_Signer_X509_Certificate $signerCertificate
     * @return bool
     * @throws LuxxPDF_Signer_Asn1_Exception
     * @throws LuxxPDF_Signer_Exception
     */
    public function verify(Certificate $signerCertificate)
    {
        $signedData = $this->getSignedData();
        if ($signedData === false) {
            return false;
        }

        $signingCertificateDigest = $signerCertificate->getDigest('md5', true);

        if (isset($this->_verifyCache[$signingCertificateDigest])) {
            return $this->_verifyCache[$signingCertificateDigest];
        }

        if (is_callable(self::$verifyCallback)) {
            $result = call_user_func(self::$verifyCallback, $this);
            if (is_bool($result)) {
                return $this->_verifyCache[$signingCertificateDigest] = $result;
            }
        }

        $signatureAlgorithm = $this->getSignatureAlgorithm();
        $map = [
            '1.2.840.113549.1.1.1' => 'rsaEncryption',
            '1.2.840.113549.1.1.4' => LuxxPDF_Signer_Digest::MD5, // md5WithRSAEncryption > MD5
            '1.2.840.113549.1.1.5' => LuxxPDF_Signer_Digest::SHA_1, // sha1WithRSAEncryption => SHA1
            '1.2.840.113549.1.1.11' => LuxxPDF_Signer_Digest::SHA_256, // sha256WithRSAEncryption => SHA256
            '1.2.840.113549.1.1.12' => LuxxPDF_Signer_Digest::SHA_384, // sha384WithRSAEncryption => SHA384
            '1.2.840.113549.1.1.13' => LuxxPDF_Signer_Digest::SHA_512, // sha512WithRSAEncryption => SHA512
        ];

        if ($signatureAlgorithm[0] === '1.2.840.113549.1.1.10' && class_exists(phpseclib\Crypt\RSA::class)) {
            /* RSASSA-PSS-params  ::=  SEQUENCE  {
             *    hashAlgorithm      [0] HashAlgorithm DEFAULT
             *                             sha1Identifier,
             *    maskGenAlgorithm   [1] MaskGenAlgorithm DEFAULT
             *                             mgf1SHA1Identifier,
             *    saltLength         [2] INTEGER DEFAULT 20,
             *    trailerField       [3] INTEGER DEFAULT 1  }
             */
            $parameters = [
                0 => LuxxPDF_Signer_Digest::SHA_1,
                1 => LuxxPDF_Signer_Digest::SHA_1,
                2 => null, // will be resolved automatically by phpseclib or extracted
                3 => 1
            ];
            /** @var LuxxPDF_Signer_Asn1_Element $parameter */
            /** @var LuxxPDF_Signer_Asn1_Element[] $signatureAlgorithm */
            foreach ($signatureAlgorithm[1]->getChildren() as $parameter) {
                $key = ord(
                    $parameter->getIdent() ^ (
                        LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC |
                        LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED
                    )
                );

                switch ($key) {
                    case 0:
                        $algorithmOid = LuxxPDF_Signer_Asn1_Oid::decode($parameter->getChild(0)->getChild(0)->getValue());
                        $parameters[0] = LuxxPDF_Signer_Digest::getByOid($algorithmOid);
                        break;
                    case 1:
                        $maskGen = $parameter->getChild(0);
                        $maskGenOid = LuxxPDF_Signer_Asn1_Oid::decode($maskGen->getChild(0)->getValue());
                        if ($maskGenOid !== '1.2.840.113549.1.1.8') {
                            throw new LuxxPDF_Signer_Asn1_Exception(
                                sprintf('Unsupported mask generation function (%s).', $maskGenOid)
                            );
                        }

                        $algorithmOid = LuxxPDF_Signer_Asn1_Oid::decode($maskGen->getChild(1)->getChild(0)->getValue());
                        $parameters[1] = LuxxPDF_Signer_Digest::getByOid($algorithmOid);
                        break;
                    case 2:
                        $parameters[2] = ord($parameter->getChild(0)->getValue());
                        break;
                }
            }

            $rsa = new phpseclib\Crypt\RSA();
            $rsa->loadKey($signerCertificate->getSubjectPublicKeyInfoRaw());
            $rsa->setHash($parameters[0]);
            $rsa->setMGFHash($parameters[1]);
            if ($parameters[2] !== null) {
                $rsa->setSaltLength($parameters[2]);
            }

            if ($signedData instanceof LuxxPDF_Core_Reader_FilePath) {
                return $this->_verifyCache[$signingCertificateDigest] = $rsa->verify(
                    file_get_contents($signedData->getPath()),
                    $this->getSignatureValue(false)
                );
            }

            return $this->_verifyCache[$signingCertificateDigest] = $rsa->verify(
                $signedData,
                $this->getSignatureValue(false)
            );
        }

        // we currently only support "rsa" signature algorithms
        if (!isset($map[$signatureAlgorithm[0]])) {
            throw new LuxxPDF_Signer_Asn1_Exception(sprintf(
                'Unsupported signature algorithm "%s".',
                $signatureAlgorithm[0]
            ));
        }

        $pubkey = openssl_get_publickey($signerCertificate->get(Format::PEM));
        if (openssl_public_decrypt($this->getSignatureValue(false), $result, $pubkey)) {
            $decryptedResult = LuxxPDF_Signer_Asn1_Element::parse($result);

            if ($decryptedResult->getChildCount() < 2) {
                return false;
            }

            $decryptedDigestAlgorithm = $decryptedResult->getChild(0);
            if (!$decryptedDigestAlgorithm || $decryptedDigestAlgorithm->getIdent() !==
                (LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE) ||
                $decryptedDigestAlgorithm->getChildCount() < 1
            ) {
                return false;
            }

            $decryptedDigestAlgorithm = $decryptedDigestAlgorithm->getChild(0)->getValue();

            $hashOid = LuxxPDF_Signer_Asn1_Oid::decode($decryptedDigestAlgorithm);

            $digestAlgorithm = LuxxPDF_Signer_Digest::getByOid($hashOid);
            if (!$digestAlgorithm) {
                throw new LuxxPDF_Signer_Asn1_Exception(sprintf('Unsupported digest algorithm "%s".', $hashOid));
            }

            $decryptedDigest = $decryptedResult->getChild(1)->getValue();
            if ($signedData instanceof  LuxxPDF_Core_Reader_FilePath) {
                $digest = hash_file($digestAlgorithm, $signedData->getPath(), true);
            } else {
                $digest = hash($digestAlgorithm, $signedData, true);
            }

            return $this->_verifyCache[$signingCertificateDigest] = ($decryptedDigest === $digest);
        }

        return $this->_verifyCache[$signingCertificateDigest] = false;
    }

}