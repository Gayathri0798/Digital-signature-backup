<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: ContentLength.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * An exception which is thrown if the reserved space in a signature template is to small
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Exception_ContentLength extends LuxxPDF_Signer_Exception
{
    /**
     * The expected Length.
     *
     * @var int
     */
    private $_expectedLength;

    /**
     * Set the expected length value.
     *
     * @param int $expectedLength
     */
    public function setExpectedLength($expectedLength)
    {
        $this->_expectedLength = $expectedLength;
    }

    /**
     * Get the expected length value.
     *
     * @return int
     */
    public function getExpectedLength()
    {
        return $this->_expectedLength;
    }
}