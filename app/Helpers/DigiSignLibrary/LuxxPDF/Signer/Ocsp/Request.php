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
use LuxxPDF_Signer_Ocsp_CertId as CertId;

/**
 * Class for creating an OCSPRequest structure.
 *
 * OCSPRequest     ::=     SEQUENCE {
 *     tbsRequest                  TBSRequest,
 *     optionalSignature   [0]     EXPLICIT Signature OPTIONAL }
 *
 * TBSRequest      ::=     SEQUENCE {
 *     version             [0]     EXPLICIT Version DEFAULT v1,
 *     requestorName       [1]     EXPLICIT GeneralName OPTIONAL,
 *     requestList                 SEQUENCE OF Request,
 *     requestExtensions   [2]     EXPLICIT Extensions OPTIONAL }
 *
 * Signature       ::=     SEQUENCE {
 *     signatureAlgorithm      AlgorithmIdentifier,
 *     signature               BIT STRING,
 *     certs               [0] EXPLICIT SEQUENCE OF Certificate
 *     OPTIONAL}
 *
 * Version         ::=             INTEGER  {  v1(0) }
 *
 * Request         ::=     SEQUENCE {
 *     reqCert                     CertID,
 *     singleRequestExtensions     [0] EXPLICIT Extensions OPTIONAL }
 *
 *
 * CertID          ::=     SEQUENCE {
 *     hashAlgorithm       AlgorithmIdentifier,
 *     issuerNameHash      OCTET STRING, -- Hash of Issuer's DN
 *     issuerKeyHash       OCTET STRING, -- Hash of Issuers public key
 *     serialNumber        CertificateSerialNumber }
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Ocsp_Request
{
    /**
     * The request ASN.1 structure.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_ocspRequest;

    /**
     * The requestList element.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_requestList;

    /**
     * A reference to the nonce element.
     *
     * @var LuxxPDF_Signer_Asn1_Element
     */
    protected $_nonce;

    /**
     * The constructor.
     *
     * @throws Exception
     */
    public function __construct()
    {
        $this->_requestList = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE
        );

        if (function_exists('random_bytes')) {
            $nonce = random_bytes(16);
        } else {
            $nonce = openssl_random_pseudo_bytes(16);
        }

        $this->_nonce = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::OCTET_STRING,
            $nonce
        );

        $requestExtensions = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::TAG_CLASS_CONTEXT_SPECIFIC | "\x02",
            '',
            [
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
                    '',
                    [
                        new LuxxPDF_Signer_Asn1_Element(
                            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
                            '',
                            [
                                new LuxxPDF_Signer_Asn1_Element(
                                    LuxxPDF_Signer_Asn1_Element::OBJECT_IDENTIFIER,
                                    LuxxPDF_Signer_Asn1_Oid::encode('1.3.6.1.5.5.7.48.1.2')
                                ),
                                new LuxxPDF_Signer_Asn1_Element(
                                    LuxxPDF_Signer_Asn1_Element::OCTET_STRING,
                                    $this->_nonce
                                )
                            ]
                        )
                    ]
                )
            ]
        );

        $this->_ocspRequest = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
            '',
            [
                // tbsRequest
                new LuxxPDF_Signer_Asn1_Element(
                    LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
                    '',
                    [
                        $this->_requestList,
                        $requestExtensions
                    ]
                )
            ]
        );
    }

    /**
     * Add a certificate to the reuqest list.
     *
     * @param LuxxPDF_Signer_X509_Certificate $certificate
     * @param LuxxPDF_Signer_X509_Certificate $issuerCertificate
     * @param string $hashAlgorithm
     * @throws LuxxPDF_Signer_Exception
     */
    public function add(
        Certificate $certificate, Certificate $issuerCertificate, $hashAlgorithm = LuxxPDF_Signer_Digest::SHA_1
    ) {
        $certId = CertId::create($certificate, $issuerCertificate, $hashAlgorithm);

        $request = new LuxxPDF_Signer_Asn1_Element(
            LuxxPDF_Signer_Asn1_Element::IS_CONSTRUCTED | LuxxPDF_Signer_Asn1_Element::SEQUENCE,
            '',
            [$certId->get()]
        );

        $this->_requestList->addChild($request);
    }

    /**
     * Get the nonce value.
     *
     * @return string
     */
    public function getNonce()
    {
        return (string)$this->_nonce;
    }

    /**
     * Get the request message.
     *
     * @return LuxxPDF_Signer_Asn1_Element
     */
    public function get()
    {
        return $this->_ocspRequest;
    }
}