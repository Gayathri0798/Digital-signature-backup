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
use LuxxPDF_Signer_ValidationRelatedInfo_CertificateResult as CertificateResult;

/**
 * Class representing a validation related information result.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_ValidationRelatedInfo_Result
{
    /**
     * All validation related informationy by certificates.
     *
     * @var LuxxPDF_Signer_ValidationRelatedInfo_CertificateResult[]
     */
    protected $_vri = [];

    /**
     * Get all certificates indexed by their digest.
     *
     * @return LuxxPDF_Signer_X509_Certificate[]
     * @see Certificate::getDigest()
     */
    public function getCertificates()
    {
        $result = [];
        foreach ($this->_vri as $digest => $certificateResult) {
            $result[$digest] = $certificateResult->getCertificate();
        }

        return $result;
    }

    /**
     * Get all OCSP responses indexed by their certificate digests.
     *
     * @return LuxxPDF_Signer_Ocsp_Response[]
     * @see Certificate::getDigest()
     */
    public function getOcspResponses()
    {
        $result = [];
        foreach ($this->_vri as $digest => $certificateResult) {
            if (!$certificateResult->hasOcspResponse()) {
                continue;
            }

            $result[$digest] = $certificateResult->getOcspResponse();
        }

        return $result;
    }

    /**
     * Get all CRLs indexed by their certificate digests.
     *
     * @return LuxxPDF_Signer_X509_Crl[]
     */
    public function getCrls()
    {
        $result = [];
        foreach ($this->_vri as $digest => $certificateResult) {
            if (!$certificateResult->hasCrl()) {
                continue;
            }

            $crl = $certificateResult->getCrl();
            $result[$crl->getDigest()] = $crl;
        }

        return $result;
    }

    /**
     * Get validation related information by a certificate.
     *
     * @param LuxxPDF_Signer_X509_Certificate $certificate
     * @return LuxxPDF_Signer_ValidationRelatedInfo_CertificateResult|false
     */
    public function getValidationRelatedInfoByCertificate(Certificate $certificate)
    {
        if (!$this->hasValidationRelatedInforForCertificate($certificate)) {
            return false;
        }

        return $this->_vri[$certificate->getDigest()];
    }

    /**
     * Checks whether this instance has validation related information of a specific certificate.
     *
     * @param LuxxPDF_Signer_X509_Certificate $certificate
     * @return bool
     */
    public function hasValidationRelatedInforForCertificate(Certificate $certificate)
    {
        return isset($this->_vri[$certificate->getDigest()]);
    }

    /**
     * Add a certificate result.
     *
     * @param LuxxPDF_Signer_ValidationRelatedInfo_CertificateResult $result
     */
    public function add(CertificateResult $result)
    {
        $this->_vri[$result->getCertificate()->getDigest()] = $result;
    }
}