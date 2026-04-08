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
 * Class representing the X509 Subject key identifier extension.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_SubjectKeyIdentifier extends Extension
{
    /**
     * Extension OID.
     *
     * @var string
     */
    const OID = '2.5.29.14';

    /**
     * Get the key identifier.
     *
     * @param bool $hex Whether the return value should be hex encoded or not.
     * @return string
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getKeyIdentifier($hex = true)
    {
        $value = $this->getExtensionValue();

        return $hex
            ? LuxxPDF_Core_Type_HexString::str2hex($value->getValue())
            : $value->getValue();
    }
}