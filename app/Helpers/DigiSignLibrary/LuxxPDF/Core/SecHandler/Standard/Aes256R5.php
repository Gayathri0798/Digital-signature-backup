<?php 
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Aes256R5.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Generator class for AES 256 bit security handler (revision 5 - DEPRECTAED IN ISO/DIS 32000-2)
 *
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_Standard_Aes256R5 extends LuxxPDF_Core_SecHandler_Standard
{
    /**
     * Factory method for AES 256 bit security handler. (revision 5 - DEPRECTAED IN ISO/DIS 32000-2)
     * 
     * @param LuxxPDF_Core_Document $document
     * @param string $ownerPassword The owner password in UTF-8 encoding
     * @param string $userPassword The user password in UTF-8 encoding
     * @param integer $permissions
     * @param boolean $encryptMetadata
     * @throws LuxxPDF_Core_SecHandler_Exception
     * @return LuxxPDF_Core_SecHandler_Standard_Aes256R5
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
        
        $encryptionDict->offsetSet('R', new LuxxPDF_Core_Type_Numeric(5));
        $encryptionDict->offsetSet('V', new LuxxPDF_Core_Type_Numeric(5));
        $encryptionDict->offsetSet('O', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('U', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(256));
        
        $cf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf = new LuxxPDF_Core_Type_Dictionary();
        $stdCf->offsetSet('CFM', new LuxxPDF_Core_Type_Name('AESV3', true));
        $stdCf->offsetSet('AuthEvent', new LuxxPDF_Core_Type_Name('DocOpen', true));
        $stdCf->offsetSet('Length', new LuxxPDF_Core_Type_Numeric(32));
        $cf->offsetSet('StdCF', $stdCf);
        $encryptionDict->offsetSet('CF', $cf);
        $encryptionDict->offsetSet('StrF', new LuxxPDF_Core_Type_Name('StdCF', true));
        $encryptionDict->offsetSet('StmF', new LuxxPDF_Core_Type_Name('StdCF', true));
        
        $encryptionDict->offsetSet('UE', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('OE', new LuxxPDF_Core_Type_String());
        $encryptionDict->offsetSet('Perms', new LuxxPDF_Core_Type_String());

        $permissions = self::ensurePermissions($permissions, 5);
        $encryptionDict->offsetSet('P', new LuxxPDF_Core_Type_Numeric($permissions));
        
        $encryptionDict->offsetSet('EncryptMetadata', new LuxxPDF_Core_Type_Boolean($encryptMetadata));
        
        $instance = new self($document, $encryptionDict);
        
        $instance->_encryptionKey = $instance->_computeEncryptionKey(null);
        
        $uValue = $instance->_computeUValue($userPassword);
        $encryptionDict->offsetGet('U')->getValue()->setValue($uValue);
	    
        // 2. Compute the 32-byte SHA-256 hash of the password concatenated with the User
        //    Key Salt. Using this hash as the key, encrypt the file encryption key using
        //    AES-256 in CBC mode with no padding and an initialization vector of zero.
        //    The resulting 32-byte string is stored as the UE key.
	    $keySalt = substr($uValue, 40);
	    $key = hash('sha256', $userPassword . $keySalt, true);

        if (LuxxPDF_Core_SecHandler::$engine === 'mcrypt') {
            $ivSize = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
            $ueValue = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $instance->_encryptionKey, MCRYPT_MODE_CBC, str_repeat("\0", $ivSize));
        } else if (LuxxPDF_Core_SecHandler::$engine === 'openssl') {
            $ivSize = openssl_cipher_iv_length('AES-256-CBC');
            $ueValue = openssl_encrypt(
                $instance->_encryptionKey,
                'AES-256-CBC',
                $key,
                OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
                str_repeat("\0", $ivSize)
            );
        } else {
            throw new BadMethodCallException(
                'Unknown/unsupported engine defined: ' . LuxxPDF_Core_SecHandler::$engine
            );
        }

        $encryptionDict->offsetGet('UE')->getValue()->setValue($ueValue);
	    
        $oValue = $instance->_computeOValue($userPassword, $ownerPassword);
        $encryptionDict->offsetGet('O')->getValue()->setValue($oValue);
	    // 2. Compute the 32-byte SHA-256 hash of the password concatenated with the Owner
	    //    Key Salt and then concatenated with the 48-byte U string as generated in
	    //    Algorithm 3.8. Using this hash as the key, encrypt the file encryption key
	    //    using AES-256 in CBC mode with no padding and an initialization vector of
	    //    zero. The resulting 32-byte string is stored as the OE key.
	    $keySalt = substr($oValue, 40);
	    $key = hash('sha256', $ownerPassword . $keySalt . $uValue, true);

        if (LuxxPDF_Core_SecHandler::$engine === 'mcrypt') {
            $ivSize  = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
            $oeValue = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $instance->_encryptionKey, MCRYPT_MODE_CBC, str_repeat("\0", $ivSize));

        } else if (LuxxPDF_Core_SecHandler::$engine === 'openssl') {
            $ivSize = openssl_cipher_iv_length('AES-256-CBC');
            $oeValue = openssl_encrypt(
                $instance->_encryptionKey,
                'AES-256-CBC',
                $key,
                OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
                str_repeat("\0", $ivSize)
            );
        } else {
            throw new BadMethodCallException(
                'Unknown/unsupported engine defined: ' . LuxxPDF_Core_SecHandler::$engine
            );
        }

        $encryptionDict->offsetGet('OE')->getValue()->setValue($oeValue);
	    
        // 1. Extend the permissions (contents of the P integer) to 64 bits by setting
        //    the upper 32 bits to all 1’s. (This allows for future extension without
        //    changing the format.)
        $perms = substr(pack('V', $permissions), 0, 4)
               . "\xFF\xFF\xFF\xFF"
               . ($encryptMetadata ? 'T' : 'F') // 8
               . 'adb'   // 9-11
               . 'SeTa'; // 12-15: 4 random bytes

        if (LuxxPDF_Core_SecHandler::$engine === 'mcrypt') {
            $ivSize     = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_ECB);
            $permsValue = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $instance->_encryptionKey, $perms, MCRYPT_MODE_ECB, str_repeat("\0", $ivSize));

        } else if (LuxxPDF_Core_SecHandler::$engine === 'openssl') {
            $ivSize = openssl_cipher_iv_length('AES-256-ECB');
            $permsValue = openssl_encrypt(
                $perms,
                'AES-256-ECB',
                $instance->_encryptionKey,
                OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING,
                str_repeat("\0", $ivSize)
            );
        } else {
            throw new BadMethodCallException(
                'Unknown/unsupported engine defined: ' . LuxxPDF_Core_SecHandler::$engine
            );
        }

	    $encryptionDict->offsetGet('Perms')->getValue()->setValue($permsValue);
	    
	    $instance->_auth = true;
	    $instance->_authMode = LuxxPDF_Core_SecHandler::OWNER;
	    
	    return $instance;
    }
}