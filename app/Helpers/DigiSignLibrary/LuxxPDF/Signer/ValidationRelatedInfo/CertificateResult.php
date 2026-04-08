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
use LuxxPDF_Signer_Ocsp_Response as OcspResponse;
use LuxxPDF_Signer_X509_Crl as Crl;

/**
 * Class representing the validation related information result of a certificate.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_ValidationRelatedInfo_CertificateResult
{
    /**
     * The certificate.
     *
     * @var LuxxPDF_Signer_X509_Certificate
     */
    protected $_certificate;

    /**
     * The OCSP response for the certificate.
     *
     * @var LuxxPDF_Signer_Ocsp_Response
     */
    protected $_ocspResponse;

    /**
     * The CRL for the certificate.
     *
     * @var LuxxPDF_Signer_X509_Crl
     */
    protected $_crl;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_X509_Certificate $certificate
     * @param LuxxPDF_Signer_Ocsp_Response|null $ocspResponse
     * @param LuxxPDF_Signer_X509_Crl|null $crl
     */
    public function __construct(
        Certificate $certificate,
        OcspResponse $ocspResponse = null,
        Crl $crl = null
    )
    {
        $this->_certificate = $certificate;
        $this->_ocspResponse = $ocspResponse;
        $this->_crl = $crl;
    }

    /**
     * Get the certificate.
     *
     * @return LuxxPDF_Signer_X509_Certificate
     */
    public function getCertificate()
    {
        return $this->_certificate;
    }

    /**
     * Checks whether an OCSP response is available or not.
     *
     * @return bool
     */
    public function hasOcspResponse()
    {
        return $this->_ocspResponse !== null;
    }

    /**
     * Get the OCSP response.
     *
     * @return bool|LuxxPDF_Signer_Ocsp_Response
     */
    public function getOcspResponse()
    {
        if (!$this->hasOcspResponse()) {
            return false;
        }

        return $this->_ocspResponse;
    }

    /**
     * Checks whether a CRL is available or not.
     *
     * @return bool
     */
    public function hasCrl()
    {
        return $this->_crl !== null;
    }

    /**
     * Get the CRL.
     *
     * @return bool|LuxxPDF_Signer_X509_Crl
     */
    public function getCrl()
    {
        if (!$this->hasCrl()) {
            return false;
        }

        return $this->_crl;
    }
}