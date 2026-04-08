<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: Writer.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class for writer constants and short hand writer object
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
class LuxxPDF_Core_Writer
    implements LuxxPDF_Core_WriteInterface
{
    /**
     * Writer status flag
     *
     * @var integer
     */
    const ACTIVE = 1;

    /**
     * Writer status flag
     *
     * @var integer
     */
    const INACTIVE = 0;

    /**
     * Writer status flag
     *
     * @var integer
     */
    const FINISHED = -1;

    /**
     * Writer status flag
     *
     * @var integer
     */
    const CLEANED_UP = -2;

    /**
     * The content of the writer
     *
     * @var string
     */
    public $content = '';

    /**
     * Writes bytes to the output.
     *
     * @param string $bytes
     */
    public function write($bytes)
    {
        $this->content .= $bytes;
    }

    /**
     * Implementation of the __toString method.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->content;
    }

}