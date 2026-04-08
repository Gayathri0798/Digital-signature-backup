<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Encoding
 * 
 * @version    $Id: EncodingInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface for encoding tables
 *
 * 
 * 
 * 
 * @subpackage Encoding
 * 
 */
interface LuxxPDF_Core_Encoding_EncodingInterface
{
    /**
     * Returns the encoding table array.
     *
     * Keys are the unicode values while the values are the code
     * points in the specific encoding.
     *
     * @return array
     */
    static public function getTable();
}