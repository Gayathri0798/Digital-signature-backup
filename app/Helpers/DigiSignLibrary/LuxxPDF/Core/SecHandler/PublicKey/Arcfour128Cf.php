<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Arcfour128Cf.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Generator class for RC4 128 bit public-key security handler with crypt filters
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_PublicKey_Arcfour128Cf extends LuxxPDF_Core_SecHandler_PublicKey
{
    /**
     * Factory method for RC4 128 bit public-key security handler with crypt filters.
     *
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_SecHandler_PublicKey_Recipient[]|LuxxPDF_Core_SecHandler_PublicKey_Recipient $recipients
     * @param boolean $encryptMetadata
     * @throws LuxxPDF_Core_SecHandler_Exception
     * @return LuxxPDF_Core_SecHandler_PublicKey_Arcfour128Cf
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
        
        $encryptionDict->offsetSet('V', new LuxxPDF_Core_Type_Numeric(4));
        $encryptionDict->offsetSet('SubFilter', new LuxxPDF_Core_Type_Name('adbe.pkcs7.s5', true));
        $encryptionDict->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(128));
        
        $encryptionDict->offsetSet('EncryptMetadata', new LuxxPDF_Core_Type_Boolean($encryptMetadata));
        
        $cf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf->offsetSet('CFM', new LuxxPDF_Core_Type_Name('V2', true));
        $stdCf->offsetSet('AuthEvent', new LuxxPDF_Core_Type_Name('DocOpen', true));
        $stdCf->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(128));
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