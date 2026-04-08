<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: WriterInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * The writer interface
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
interface LuxxPDF_Core_Writer_WriterInterface
    extends LuxxPDF_Core_WriteInterface
{
    /**
     * Method called when the writing process starts.
     *
     * This method could send for example headers.
     */
    public function start();

    /**
     * This method is called when the writing process is finished.
     *
     * It could close a file handle for example or send headers and flush a buffer.
     */
    public function finish();

    /**
     * Get the current writer status.
     *
     * @see LuxxPDF_Core_Writer
     * @return integer
     */
    public function getStatus();

    /**
     * Gets the current position/offset.
     *
     * @return integer
     */
    public function getPos();

    /**
     * Method called if a documents cleanUp-method is called.
     */
    public function cleanUp();
}