<?php 
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Arcfour128Cf.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Generator class for RC4 128 bit security handler with crypt filters
 * 
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_Standard_Arcfour128Cf extends LuxxPDF_Core_SecHandler_Standard
{
    /**
     * Factory method for RC4 128 bit security handler with crypt filters.
     * 
     * @param LuxxPDF_Core_Document $document
     * @param string $ownerPassword The owner password in PDFDocEncoding
     * @param string $userPassword The user password in PDFDocEncoding
     * @param integer $permissions
     * @param boolean $encryptMetadata
     * @throws LuxxPDF_Core_SecHandler_Exception
     * @return LuxxPDF_Core_SecHandler_Standard_Arcfour128Cf
     */
    static public function factory(
        LuxxPDF_Core_Document $document,
        $ownerPassword,
        $userPassword = '',
        $permissions = 0,
        $encryptMetadata = true
    )
    {
        $encryptionDict = new LuxxPDF_Core_Type_Dictionary();
        $encryptionDict->offsetSet('Filter', new LuxxPDF_Core_Type_Name('Standard', true));
        
        $encryptionDict->offsetSet('R', new LuxxPDF_Core_Type_Numeric(4));
        $encryptionDict->offsetSet('V', new LuxxPDF_Core_Type_Numeric(4));
        $encryptionDict->offsetSet('O', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('U', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(128));

        $permissions = self::ensurePermissions($permissions, 4);
        $encryptionDict->offsetSet('P', new LuxxPDF_Core_Type_Numeric($permissions));
        
        $encryptionDict->offsetSet('EncryptMetadata', new LuxxPDF_Core_Type_Boolean($encryptMetadata));
        
        $cf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf->offsetSet('CFM', new LuxxPDF_Core_Type_Name('V2', true));
        $stdCf->offsetSet('AuthEvent', new LuxxPDF_Core_Type_Name('DocOpen', true));
        $stdCf->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(16));
        $cf->offsetSet('StdCF', $stdCf);
        $encryptionDict->offsetSet('CF', $cf);
        $encryptionDict->offsetSet('StrF', new LuxxPDF_Core_Type_Name('StdCF', true));
        $encryptionDict->offsetSet('StmF', new LuxxPDF_Core_Type_Name('StdCF', true));
        
        $instance = new self($document, $encryptionDict);
        
        $oValue = $instance->_computeOValue($userPassword, $ownerPassword);
        $encryptionDict->offsetGet('O')->getValue()->setValue($oValue);
        
	    $encryptionKey = $instance->_computeEncryptionKey($userPassword);
	    
	    $uValue = $instance->_computeUValue($encryptionKey);
	    $encryptionDict->offsetGet('U')->getValue()->setValue($uValue);
	    
	    $instance->_encryptionKey = $encryptionKey;
	    $instance->_auth = true;
	    $instance->_authMode = LuxxPDF_Core_SecHandler::OWNER;
	    
	    return $instance;
    }
}