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

use LuxxPDF_Signer_ValidationRelatedInfo_Result as Result;
use LuxxPDF_Signer_X509_Certificate as Certificate;
use LuxxPDF_Signer_Cms_SignedData as SignedData;

/**
 * Class representing a validation related information result by a SignedData object.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_ValidationRelatedInfo_ResultBySignedData extends Result
{
    /**
     * The signing certificate.
     *
     * @var Certificate
     */
    protected $_signingCertificate;

    /**
     * The SigneData object.
     *
     * @var SignedData
     */
    protected $_signedData;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_ValidationRelatedInfo_Result $parent
     * @param LuxxPDF_Signer_X509_Certificate $signingCertificate
     * @param LuxxPDF_Signer_Cms_SignedData $signedData
     */
    public function __construct(Result $parent, Certificate $signingCertificate, SignedData $signedData)
    {
        $this->_vri = $parent->_vri;
        $this->_signingCertificate = $signingCertificate;
        $this->_signedData = $signedData;
    }

    /**
     * Get the signing certificate.
     *
     * @return LuxxPDF_Signer_X509_Certificate
     */
    public function getSigningCertificate()
    {
        return $this->_signingCertificate;
    }

    /**
     * Get the SignedData object.
     *
     * @return LuxxPDF_Signer_Cms_SignedData
     */
    public function getSignedData()
    {
        return $this->_signedData;
    }
}