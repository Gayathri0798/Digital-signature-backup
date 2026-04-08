<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: FileInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * An interface for file writer classes.
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
interface LuxxPDF_Core_Writer_FileInterface
{
    /**
     * Get the path of the file.
     *
     * @return string
     */
    public function getPath();
}