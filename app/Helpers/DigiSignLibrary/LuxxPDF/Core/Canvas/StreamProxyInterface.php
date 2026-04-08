<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: StreamProxyInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface of a StreamProxy
 *
 * 
 * 
 * 
 * 
 */
interface LuxxPDF_Core_Canvas_StreamProxyInterface
    extends LuxxPDF_Core_WriteInterface
{
    /**
     * Clears the complete canvas content.
     */
    public function clear();

    /**
     * Get the whole byte stream of the canvas.
     *
     * @return string
     */
    public function getStream();
}