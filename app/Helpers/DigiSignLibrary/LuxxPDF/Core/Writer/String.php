<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: String.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A writer class for string results
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
class LuxxPDF_Core_Writer_String
    extends LuxxPDF_Core_Writer_Echo
{
    /**
     * The string buffer
     *
     * @var string
     */
    protected $_buffer = '';

    /**
     * Initiate the buffer property.
     */
    public function start()
    {
        $this->_buffer = '';
        parent::start();
    }

    /**
     * Add content to the buffer.
     *
     * @param string $s
     */
    public function write($s)
    {
        $this->_buffer .= $s;
        $this->_pos += strlen($s);
    }

    /**
     * Get the string buffer.
     *
     * @return string
     */
    public function getBuffer()
    {
        return $this->_buffer;
    }

    /**
     * __toString()-implementation.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->getBuffer();
    }
}