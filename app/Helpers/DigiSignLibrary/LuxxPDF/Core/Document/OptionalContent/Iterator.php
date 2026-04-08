<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Iterator.php 1444 2020-03-17 20:17:45Z  $
 */

/**
 * Optional content iterator
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_OptionalContent_Iterator extends RecursiveIteratorIterator
{
    /**
     * Return the current value as an {@link LuxxPDF_Core_Document_OptionalContent_Group} object if possible.
     * 
     * @return LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Document_OptionalContent_Group
     * @see RecursiveIteratorIterator::current()
     */
    public function current()
    {
        $current = parent::current();
        
        if ($current->ensure() instanceof LuxxPDF_Core_Type_Dictionary) {
            return new LuxxPDF_Core_Document_OptionalContent_Group($current);
        }
        
        return $current;
    }
}