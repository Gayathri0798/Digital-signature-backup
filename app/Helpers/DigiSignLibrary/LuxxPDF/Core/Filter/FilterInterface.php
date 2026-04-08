<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 * @version    $Id: FilterInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A filter interface
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 */
interface LuxxPDF_Core_Filter_FilterInterface
{
    /**
     * Decode a string.
     *
     * @param string $data The input string
     * @return string
     */
    public function decode($data);

    /**
     * Encodes a string.
     *
     * @param string $data The input string
     * @return string
     */
    public function encode($data);
}