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
interface LuxxPDF_Signer_Timestamp_Module_ModuleInterface
{
    /**
     * Create the timestamp signature.
     *
     * @param string|LuxxPDF_Core_Reader_FilePath $data
     * @return string
     */
    public function createTimestamp($data);
}