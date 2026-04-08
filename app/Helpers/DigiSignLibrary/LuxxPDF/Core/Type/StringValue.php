<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: StringValue.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface for string values
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @see LuxxPDF_Core_Type_String, LuxxPDF_Core_Type_HexString
 */
interface LuxxPDF_Core_Type_StringValue
{
    
  /* We cannot defined the methods here because they are already declared to be abstract
   * in LuxxPDF_Core_Type_AbstractType.
   */
    
    /**
     * Get the string value
     * 
     * @return string
     */
    // public function getValue();
    
    /**
     * Set the string value
     * 
     * @param string $value
     */
    // public function setValue($value);
}