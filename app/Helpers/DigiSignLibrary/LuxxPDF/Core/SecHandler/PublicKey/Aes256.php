<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Aes256.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Generator class for AES 256 bit public-key security handler
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_PublicKey_Aes256 extends LuxxPDF_Core_SecHandler_PublicKey
{
    /**
     * Factory method for AES 256 bit public-key security handler.
     *
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_SecHandler_PublicKey_Recipient[]|LuxxPDF_Core_SecHandler_PublicKey_Recipient $recipients
     * @param boolean $encryptMetadata
     * @throws LuxxPDF_Core_SecHandler_Exception
     * @return LuxxPDF_Core_SecHandler_PublicKey_Aes256
     */
    static public function factory(
        LuxxPDF_Core_Document $document,
        $recipients,
        $encryptMetadata = true
    )
    {
        if (!is_array($recipients)) {
            $recipients = [$recipients];
        }

        $encryptionDict = new LuxxPDF_Core_Type_Dictionary();
        $encryptionDict->offsetSet('Filter', new LuxxPDF_Core_Type_Name('Adobe.PubSec', true));
        
        $encryptionDict->offsetSet('V', new LuxxPDF_Core_Type_Numeric(5));
        $encryptionDict->offsetSet('SubFilter', new LuxxPDF_Core_Type_Name('adbe.pkcs7.s5', true));
        $encryptionDict->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(256));
        
        $encryptionDict->offsetSet('EncryptMetadata', new LuxxPDF_Core_Type_Boolean($encryptMetadata));
        
        $cf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf->offsetSet('CFM', new LuxxPDF_Core_Type_Name('AESV3', true));
        $stdCf->offsetSet('AuthEvent', new LuxxPDF_Core_Type_Name('DocOpen', true));
        $stdCf->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(256));
        $cf->offsetSet('DefaultCryptFilter', $stdCf);
        $encryptionDict->offsetSet('CF', $cf);
        $encryptionDict->offsetSet('StrF', new LuxxPDF_Core_Type_Name('DefaultCryptFilter', true));
        $encryptionDict->offsetSet('StmF', new LuxxPDF_Core_Type_Name('DefaultCryptFilter', true));

        $_recipients = new LuxxPDF_Core_Type_Array();
        $stdCf->offsetSet('Recipients', $_recipients);
        $stdCf->offsetSet('EncryptMetadata', new LuxxPDF_Core_Type_Boolean($encryptMetadata));

        $instance = new self($document, $encryptionDict);

        // create a 20byte seed
        $seed = LuxxPDF_Core_SecHandler::generateRandomBytes(20);
        $envelopes = $instance->_prepareEnvelopes($recipients, $seed);

        $encryptionKey = $instance->_computeEncryptionKey($envelopes, $seed, $encryptMetadata);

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