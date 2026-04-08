<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Arcfour128.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Generator class for RC4 40 bit public-key security handler
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_PublicKey_Arcfour128 extends LuxxPDF_Core_SecHandler_PublicKey
{
    /**
     * Factory method for RC4 128 bit public-key security handler.
     *
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_SecHandler_PublicKey_Recipient[]|LuxxPDF_Core_SecHandler_PublicKey_Recipient $recipients
     * @throws LuxxPDF_Core_SecHandler_Exception
     * @return LuxxPDF_Core_SecHandler_PublicKey_Arcfour128
     */
    static public function factory(
        LuxxPDF_Core_Document $document,
        $recipients
    )
    {
        if (!is_array($recipients)) {
            $recipients = [$recipients];
        }

        $encryptionDict = new LuxxPDF_Core_Type_Dictionary();
        $encryptionDict->offsetSet('Filter', new LuxxPDF_Core_Type_Name('Adobe.PubSec', true));
        
        $encryptionDict->offsetSet('V', new LuxxPDF_Core_Type_Numeric(2));
        $encryptionDict->offsetSet('SubFilter', new LuxxPDF_Core_Type_Name('adbe.pkcs7.s4', true));
        $encryptionDict->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(128));
        // Resolved from Acrobat but undocumentated and not consistent with other generators...
        // $encryptionDict->offsetSet('R', new LuxxPDF_Core_Type_Numeric(131105));

        $_recipients = new LuxxPDF_Core_Type_Array();
        $encryptionDict->offsetSet('Recipients', $_recipients);

        $instance = new self($document, $encryptionDict);

        // create a 20byte seed
        $seed = LuxxPDF_Core_SecHandler::generateRandomBytes(20);
        $envelopes = $instance->_prepareEnvelopes($recipients, $seed);

        $encryptionKey = $instance->_computeEncryptionKey($envelopes, $seed);

        foreach ($envelopes AS $envelope) {
            $_envelope =  new LuxxPDF_Core_Type_String($envelope);
            $_envelope->setBypassSecHandler();
            $_recipients[] = $_envelope;
        }

	    $instance->_encryptionKey = $encryptionKey;
	    $instance->_auth = true;
	    $instance->_authMode = LuxxPDF_Core_SecHandler::OWNER;
	    
	    return $instance;
    }
}