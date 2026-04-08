<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: ContainerInterface.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * An interface for objects which contains a canvas object.
 *
 * 
 * 
 * 
 * @subpackage Canvas
 * 
 */
interface LuxxPDF_Core_Canvas_ContainerInterface
{
    /**
     * Get the indirect object of the container.
     *
     * This could be an object holding a dictionary or a stream.
     *
     * @param bool $observe
     * @return LuxxPDF_Core_Type_IndirectObject
     */
    public function getObject($observe = false);

    /**
     * Get the stream proxy object.
     *
     * @return LuxxPDF_Core_Canvas_StreamProxyInterface
     */
    public function getStreamProxy();

    /**
     * Get the width for the canvas.
     *
     * @return float
     */
    public function getWidth();

    /**
     * Get the height for the canvas.
     *
     * @return float
     */
    public function getHeight();
}