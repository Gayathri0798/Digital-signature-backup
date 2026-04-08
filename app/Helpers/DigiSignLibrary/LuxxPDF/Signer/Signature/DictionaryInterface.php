<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: DictionaryInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * An interface that can be used in a signature or timestamp modul to update the signature dictionary.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_Signature_DictionaryInterface
{
    /**
     * Method to update the signature dictionary.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dictionary
     */
    public function updateSignatureDictionary(LuxxPDF_Core_Type_Dictionary $dictionary);
}