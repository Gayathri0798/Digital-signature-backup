<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: NameTree.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Data structure class for Name Trees
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
class LuxxPDF_Core_DataStructure_NameTree
    extends LuxxPDF_Core_DataStructure_Tree
{
    /**
     * Callback function to build unique names.
     *
     * @param string $name
     * @param integer $i Attempt count
     * @return string
     */
    static public function adjustNameCallback($name, $i)
    {
        if (LuxxPDF_Core_Encoding::isUtf16Be($name)) {
            $i = LuxxPDF_Core_Encoding::convert($i, 'ISO-8859-1', 'UTF-16BE');
        }

        return $name . '.' . $i;
    }

    /**
     * Get the entries key name for this implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getEntriesKeyName()
     * @return string
     */
    protected function _getEntriesKeyName()
    {
        return 'Names';
    }

    /**
     * Get the key class name used by this tree implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getKeyClassName()
     * @return string
     */
    protected function _getKeyClassName()
    {
        return 'LuxxPDF_Core_Type_String';
    }

    /**
     * Get the key instance name by tree implementation.
     *
     * @return string
     */
    protected function _getKeyInstanceName()
    {
        return 'LuxxPDF_Core_Type_StringValue';
    }

    /**
     * Get the sort type for this tree implementation.
     *
     * @see LuxxPDF_Core_DataStructure_Tree::_getSortType()
     * @return integer
     */
    protected function _getSortType()
    {
        return SORT_STRING;
    }
}