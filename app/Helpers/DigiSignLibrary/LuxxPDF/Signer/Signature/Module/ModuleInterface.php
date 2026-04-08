<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: ModuleInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * The signature module interface
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_Signature_Module_ModuleInterface
{
    /**
     * Create a signature for the file in the given $tmpPath.
     *
     * @param LuxxPDF_Core_Reader_FilePath $tmpPath
     * @return string
     */
    public function createSignature(LuxxPDF_Core_Reader_FilePath $tmpPath);
}