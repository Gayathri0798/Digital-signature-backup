<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: Operators.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Abstract class for accessing canvas helper objects
 *
 * 
 * 
 * 
 * @subpackage Canvas
 * 
 */
abstract class LuxxPDF_Core_Canvas_Operators
{
    /**
     * The origin canvas object
     *
     * @var LuxxPDF_Core_Canvas
     */
    protected $_canvas;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Canvas $canvas
     */
    public function __construct(LuxxPDF_Core_Canvas $canvas)
    {
        $this->_canvas = $canvas;
    }

    /**
     * Release objects to free memory and cycled references.
     *
     * After calling this method the instance of this object is unusable!
     *
     * @return void
     */
    public function cleanUp()
    {
        $this->_canvas = null;
    }

    /**
     * Get the draw helper.
     *
     * @return LuxxPDF_Core_Canvas_Draw
     */
    public function draw()
    {
        return $this->_canvas->draw();
    }

    /**
     * Get the path helper.
     *
     * @return LuxxPDF_Core_Canvas_Path
     */
    public function path()
    {
        return $this->_canvas->path();
    }

    /**
     * Get the text helper.
     *
     * @return LuxxPDF_Core_Canvas_Text
     */
    public function text()
    {
        return $this->_canvas->text();
    }
}