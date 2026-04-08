<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: OpenSslCliCms.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A signature module which uses the CMS utility of OpenSSL via command line.
 *
 * The CMS utility is described here: {@link http://www.openssl.org/docs/apps/cms.html}.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Signature_Module_OpenSslCliCms extends LuxxPDF_Signer_Signature_Module_OpenSslCli
{
    /**
     * The digest algorithm to use when signing
     *
     * @var string
     */
    protected $_digest = LuxxPDF_Signer_Digest::SHA_256;

    /**
     * Returns the name of the OpenSSL utitlity.
     *
     * @return string
     */
    protected function _getUtility()
    {
        return 'cms';
    }
}