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

use LuxxPDF_Signer_Cms_SignedData as SignedData;
use LuxxPDF_Signer_Asn1_Time as Time;
use LuxxPDF_Signer_X509_Certificate as Certificate;

/**
 * Class representing a Timestamp Token
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Tsp_Token extends SignedData
{
    /**
     * The token message.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_message;

    /**
     * @var
     */
    protected $_tstInfo;

    /**
     * {@link LuxxPDF_Signer_Tsp_Token}  constructor.
     *
     * @param LuxxPDF_Signer_Asn1_Element $message
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function __construct(LuxxPDF_Signer_Asn1_Element $message)
    {
        /* TimeStampToken ::= ContentInfo
         *   -- contentType is id-signedData ([CMS]) <-- 1.2.840.113549.1.7.2
         *   -- content is SignedData ([CMS])
         */
        $tsToken = $message;

        /* SignedData ::= SEQUENCE {
         *   version Version,
         *   digestAlgorithms DigestAlgorithmIdentifiers,
         *   contentInfo ContentInfo,
         *   certificates
         *      [0] IMPLICIT ExtendedCertificatesAndCertificates
         *        OPTIONAL,
         *   crls
         *      [1] IMPLICIT CertificateRevocationLists OPTIONAL,
         *   signerInfos SignerInfos }
         */
        $content = LuxxPDF_Signer_Asn1_Element::findByPath('1/0', $tsToken);

        if (!$content || $content->getChildCount() < 3) {
            throw new InvalidArgumentException(
                'SignedData structure in timestamp response not found or invalid.'
            );
        }
        $contentInfo = $content->getChild(2);

        $contentType = LuxxPDF_Signer_Asn1_Oid::decode($contentInfo->getChild(0)->getValue());
        if ($contentType !== '1.2.840.113549.1.9.16.1.4') {
            throw new InvalidArgumentException(
                sprintf('Timestamp response uses invalid content type: %s', $contentType)
            );
        }

        $tstInfo = LuxxPDF_Signer_Asn1_Element::parse(
            LuxxPDF_Signer_Asn1_Element::findByPath('1/0', $contentInfo)->getValue()
        );

        // check for messageImprint
        $messageImprint = $tstInfo->getChild(2);
        if (!$messageImprint ||  $messageImprint->getIdent() !==
            (LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE)
        ) {
            throw new InvalidArgumentException(
                'Timestamp response has no or invalid message imprint.'
            );
        }

        $this->_tstInfo = $tstInfo;
        $this->_message = $message;
    }

    /**
     * Get the timestamp token info element.
     *
     * @return LuxxPDF_Signer_Asn1_Element
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    protected function _getTstInfo()
    {
        return $this->_tstInfo;
    }

    /**
     * Get the message imprint element.
     *
     * @return bool|LuxxPDF_Signer_Asn1_Element
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getMessageImprint()
    {
        return $this->_getTstInfo()->getChild(2);
    }

    /**
     * Get the serial number of the token.
     *
     * @return string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getSerialNumber()
    {
        return LuxxPDF_Core_Type_HexString::str2hex(
            $this->_getTstInfo()->getChild(3)->getValue()
        );
    }

    /**
     * Get the gerneation time.
     *
     * @return DateTime
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getGenerationTime()
    {
        $genTime = $this->_getTstInfo()->getChild(4);
        return Time::decode($genTime);
    }

    /**
     * Get the none value.
     *
     * @return bool|string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getNonce()
    {
        $tstInfo = $this->_getTstInfo();
        $offset = 5;

        $element = $tstInfo->getChild($offset);
        while ($element && $element->getIdent() !== LuxxPDF_Signer_Asn1_Element::INTEGER) {
            $element = $tstInfo->getChild(++$offset);
        }

        if ($element === false) {
            return false;
        }

        return $element->getValue();
    }

    /**
     * Overwritte to disable this method. It is not allowed to use it in a timestamp token instance.
     *
     * @param LuxxPDF_Core_Reader_FilePath|string $detachedSignedData
     */
    public function setDetachedSignedData($detachedSignedData)
    {
        throw new BadMethodCallException('A timestamp response does not requires detached signed data.');
    }

    /**
     * @inheritDoc
     * @throws LuxxPDF_Signer_Asn1_Exception
     * @throws LuxxPDF_Signer_Exception
     */
    public function verify(Certificate $signerCertificate)
    {
        $this->_detachedSignedData = $this->_getTstInfo();
        $result = parent::verify($signerCertificate);
        $this->_detachedSignedData = null;

        return $result;
    }

    /**
     * Verifies the message imprint.
     *
     * @param string|LuxxPDF_Core_Reader_FilePath $data
     * @return bool
     * @throws LuxxPDF_Signer_Asn1_Exception
     * @throws LuxxPDF_Signer_Exception
     */
    public function verifyMessageImprint($data)
    {
        $messageImprint = $this->getMessageImprint();
        $hashAlgorithmOid = LuxxPDF_Signer_Asn1_Oid::decode($messageImprint->getChild(0)->getChild(0)->getValue());
        $hashAlgorithm = LuxxPDF_Signer_Digest::getByOid($hashAlgorithmOid);
        if ($hashAlgorithm) {
            if ($data instanceof LuxxPDF_Core_Reader_FilePath) {
                $hash = hash_file($hashAlgorithm, $data->getPath(), true);
            } else {
                $hash = hash($hashAlgorithm, $data, true);
            }

            return ($hash === $messageImprint->getChild(1)->getValue());
        }

        throw new LuxxPDF_Signer_Exception(sprintf('Unsupported hash algorithm (%s).', $hashAlgorithmOid));
    }
}