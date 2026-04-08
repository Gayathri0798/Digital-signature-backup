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

/**
 * Helper class to create and decode CertID structures.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Ocsp_CertId
{
    /**
     * The CertId ASN.1 structure.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_certId;

    /**
     * Static function to create an CertId ASN.1 structure by a certificate, issuer certificate and hash algorithm.
     *
     * @param LuxxPDF_Signer_X509_Certificate $certificate
     * @param LuxxPDF_Signer_X509_Certificate $issuerCertificate
     * @param string $hashAlgorithm
     * @return static
     * @throws LuxxPDF_Signer_Exception
     */
    public static function create(
        Certificate $certificate, Certificate $issuerCertificate, $hashAlgorithm = LuxxPDF_Signer_Digest::SHA_1
    ) {
        $certId = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
            '',
            [
                // hashAlgorithm
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::SEQUENCE | LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED, '',
                    [
                        new LuxxPDF_Signer_Asn1_Element(
                            LuxxPDF_Signer_Asn1_Element::OBJECT_IDENTIFIER,
                            LuxxPDF_Signer_Asn1_Oid::encode(LuxxPDF_Signer_Digest::getOid($hashAlgorithm))
                        ),
                        new LuxxPDF_Signer_Asn1_Element(LuxxPDF_Signer_Asn1_Element::NULL)
                    ]
                ),
                /* issuerNameHash
                 * ... is the hash of the Issuer's distinguished name. The
                 * hash shall be calculated over the DER encoding of the issuer's name
                 * field in the certificate being checked.
                 */
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::OCTET_STRING,
                    hash($hashAlgorithm, $certificate->getIssuerNameRaw(), true)
                ),
                // issuerKeyHash
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::OCTET_STRING,
                    hash($hashAlgorithm, $issuerCertificate->getSubjectPublicKeyInfoRaw(), true)
                ),
                // serialNumber
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::INTEGER,
                    LuxxPDF_Core_Type_HexString::hex2str($certificate->getSerialNumber())
                )
            ]
        );

        return new static($certId);
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_Asn1_Element $certId The CertId ASN.1 element.
     */
    public function __construct(LuxxPDF_Signer_Asn1_Element $certId)
    {
        if (
            $certId->getIdent() !==
            (LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE)
            || $certId->getChildCount() !== 4
        ) {
            throw new InvalidArgumentException('Invalid CertID structure.');
        }

        $hashAlgorithm = $certId->getChild(0);
        if (
            $hashAlgorithm->getIdent() !==
            (LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE)
            || $hashAlgorithm->getChildCount() < 1
        ) {
            throw new InvalidArgumentException('Invalid CertID structure (hashAlgorithm).');
        }

        $hashAlgorithmIdentifier = $hashAlgorithm->getChild(0);
        if (
            $hashAlgorithmIdentifier->getIdent() !== LuxxPDF_Signer_Asn1_Element::OBJECT_IDENTIFIER
        ) {
            throw new InvalidArgumentException('Invalid CertID structure (hashAlgorithm > hashAlgorithmIdentifier).');
        }

        $issuerNameHash = $certId->getChild(1);
        if ($issuerNameHash->getIdent() !== LuxxPDF_Signer_Asn1_Element::OCTET_STRING) {
            throw new InvalidArgumentException('Invalid CertID structure (issuerNameHash).');
        }

        $issuerKeyHash = $certId->getChild(2);
        if ($issuerKeyHash->getIdent() !== LuxxPDF_Signer_Asn1_Element::OCTET_STRING) {
            throw new InvalidArgumentException('Invalid CertID structure (issuerKeyHash).');
        }

        $serialNumber = $certId->getChild(3);
        if ($serialNumber->getIdent() !== LuxxPDF_Signer_Asn1_Element::INTEGER) {
            throw new InvalidArgumentException('Invalid CertID structure (serialNumber).');
        }

        $this->_certId = $certId;
    }

    /**
     * Get the CertId ASN.1 element.
     *
     * @return LuxxPDF_Signer_Asn1_Element
     */
    public function get()
    {
        return $this->_certId;
    }

    /**
     * Check if this CertId value is equal to another instance.
     *
     * @param LuxxPDF_Signer_Ocsp_CertId $certId
     * @return bool
     */
    public function equals(LuxxPDF_Signer_Ocsp_CertId $certId)
    {
        return ((string)$certId->get()) === ((string)$this->get());
    }
}