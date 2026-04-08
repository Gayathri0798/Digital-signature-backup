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
 * Class representing the X509 OCSP No Check Extension extension.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_X509_Extension_OcspNoCheck extends Extension
{
    /**
     * Extension OID.
     *
     * @var string
     */
    const OID = '1.3.6.1.5.5.7.48.1.5';
}