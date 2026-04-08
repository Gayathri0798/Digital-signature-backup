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

use LuxxPDF_Signer_X509_Extension_Extension as Extension;

/**
 * Class representing the X509 Basic Constraints extension.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_BasicConstraints extends Extension
{
    /**
     * Extension OID.
     *
     * @var string
     */
    const OID = '2.5.29.19';

    /**
     * Get the cA value.
     *
     * @return bool
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function isCa()
    {
        $extValue = $this->getExtensionValue();

        $cA = $extValue->getChild(0);
        if ($cA) {
            return $cA->getValue() !== "\x00";
        }

        return false;
    }

    /**
     * Get the maximum number of CA certificates that may follow this certificate in a certification path.
     *
     * @return false|int
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getPathLengthConstraint()
    {
        $extValue = $this->getExtensionValue();

        $pathLengthConstraint = $extValue->getChild(0);
        if ($pathLengthConstraint && $pathLengthConstraint->getIdent() === LuxxPDF_Signer_Asn1_Element::BOOLEAN) {
            $pathLengthConstraint = $extValue->getChild(1);
        }

        if (!$pathLengthConstraint) {
            return false;
        }

        return ord($pathLengthConstraint->getValue());
    }
}