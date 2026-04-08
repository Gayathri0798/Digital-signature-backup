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

use LuxxPDF_Signer_ValidationRelatedInfo_ResultBySignedData as ResultBySignedData;
use LuxxPDF_Signer_ValidationRelatedInfo_IntegrityResult as IntegrityResult;

/**
 * Class representing a validation related information result by a signature field name.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_ValidationRelatedInfo_ResultByField extends ResultBySignedData
{
    /**
     * The integrity result of a signature field.
     *
     * @var IntegrityResult
     */
    protected $_integrityResult;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Signer_ValidationRelatedInfo_ResultBySignedData $parent
     * @param LuxxPDF_Signer_ValidationRelatedInfo_IntegrityResult $integrityResult
     */
    public function __construct(
        ResultBySignedData $parent,
        IntegrityResult $integrityResult
    )
    {
        parent::__construct($parent, $parent->_signingCertificate, $parent->_signedData);
        $this->_integrityResult = $integrityResult;
    }

    /**
     * Get the integrity result object of the signature field.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_IntegrityResult
     */
    public function getIntegrityResult()
    {
        return $this->_integrityResult;
    }

    /**
     * Get the properties from the PDF signature value.
     *
     * @return array
     */
    public function getSignatureProperties()
    {
        $value = $this->getIntegrityResult()->getField()->getValue()->ensure();
        $signatureProperties = [];
        foreach ([
                     LuxxPDF_Signer::PROP_NAME,
                     LuxxPDF_Signer::PROP_LOCATION,
                     LuxxPDF_Signer::PROP_CONTACT_INFO,
                     LuxxPDF_Signer::PROP_REASON,
                     LuxxPDF_Signer::PROP_TIME_OF_SIGNING
                 ] AS $property) {
            if (!$value->offsetExists($property)) {
                continue;
            }

            $propertyValue = $value->getValue($property)->ensure()->getValue();
            if ($property === LuxxPDF_Signer::PROP_TIME_OF_SIGNING) {
                $propertyValue = LuxxPDF_Core_DataStructure_Date::stringToDateTime($propertyValue);
            } else {
                $propertyValue = LuxxPDF_Core_Encoding::convertPdfString($propertyValue);
            }

            $signatureProperties[$property] = $propertyValue;
        }

        return $signatureProperties;
    }

    /**
     * Check whether the signature of this field is a certified signature or not.
     *
     * @return bool
     */
    public function isCertified()
    {
        $value = $this->getIntegrityResult()->getField()->getValue()->ensure();
        $references = $value->getValue('Reference');
        // TODO: Check references for allowed changes
        return  $references !== null;
    }
}