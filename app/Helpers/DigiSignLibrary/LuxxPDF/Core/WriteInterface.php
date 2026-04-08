<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: WriteInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A simple write interface
 *
 * 
 * 
 * 
 * 
 */
interface LuxxPDF_Core_WriteInterface
{
    /**
     * Writes bytes to the output.
     *
     * @param string $bytes
     */
    public function write($bytes);
}