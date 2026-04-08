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
 * Class representing the Adobe proprietary X509 Time-stamp extension.
 *
 * Provides the server with the URL to use to signatures created using this credential.
 *
 * @see https://www.adobe.com/devnet-docs/etk_deprecated/tools/DigSig/oids.html#x-509-extension-oids
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_TimeStamp extends Extension
{
    /**
     * Extension OID.
     *
     * @var string
     */
    const OID = '1.2.840.113583.1.1.9.1';

    /**
     * Get the extension version.
     *
     * @return int
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function getVersion()
    {
        $extValue = $this->getExtensionValue();
        return ord($extValue->getChild(0)->getValue());
    }

    /**
     * Get the Location of the time stamp server.
     *
     * @return string
     * @throws LuxxPDF_Signer_Asn1_Exception
     * @throws LuxxPDF_Signer_Exception
     */
    public function getLocation()
    {
        if ($this->getVersion() !== 1) {
            throw new LuxxPDF_Signer_Exception(
                sprintf('Unsupported version (%s) in Time-stamp extension.', $this->getVersion())
            );
        }

        $extValue = $this->getExtensionValue();
        return $extValue->getChild(1)->getValue();
    }

    /**
     * Get whether the server requires authentication or not.
     *
     * @return bool
     * @throws LuxxPDF_Signer_Asn1_Exception
     */
    public function requiresAuth()
    {
        $extValue = $this->getExtensionValue();

        $requiresAuth = $extValue->getChild(2);
        if ($requiresAuth) {
            return $requiresAuth->getValue() !== "\x00";
        }

        return false;
    }
}
