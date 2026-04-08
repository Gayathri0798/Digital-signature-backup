<?php 
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 * @version    $Id: Exception.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Security handler exception
 * 
 * 
 * 
 * 
 * @subpackage SecHandler
 * 
 */
class LuxxPDF_Core_SecHandler_Exception extends LuxxPDF_Core_Exception
{
  /** Constants prefix: 0x06 **/
    
    /**
     * @var integer
     */
    const NOT_AUTHENTICATED = 0x0600;
    
    /**
     * @var integer
     */
    const UNSUPPORTED_CRYPT_FILTER_METHOD = 0x0601;
    
    /**
     * @var integer
     */
    const UNSUPPORTED_REVISION = 0x0602;
    
    /**
     * @var integer
     */
    const NOT_ALLOWED = 0x0603;
    
}