<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: DocumentInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * An interface that can be used in a signature or timestamp modul to update the document before the signature creation.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_Signature_DocumentInterface
{
    /**
     * Method to allow updates onto the document instance.
     *
     * @param LuxxPDF_Core_Document $document
     */
    public function updateDocument(LuxxPDF_Core_Document $document);
}