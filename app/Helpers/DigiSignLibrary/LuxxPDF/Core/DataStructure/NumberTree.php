<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: NumberTree.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Data structure class for Number Trees
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
class LuxxPDF_Core_DataStructure_NumberTree
    extends LuxxPDF_Core_DataStructure_Tree
{
    /**
     * Get the entries key name for this implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getEntriesKeyName()
     * @return string
     */
    protected function _getEntriesKeyName()
    {
        return 'Nums';
    }

    /**
     * Get the key class name used by this tree implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getKeyClassName()
     * @return string
     */
    protected function _getKeyClassName()
    {
        return 'LuxxPDF_Core_Type_Numeric';
    }

    /**
     * Get the sort type for this tree implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getSortType()
     * @return integer
     */
    protected function _getSortType()
    {
        return SORT_NUMERIC;
    }
}