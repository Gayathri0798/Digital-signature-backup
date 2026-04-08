<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id$
 */

/**
 * Class representing an application extension inside of a GIF.
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Gif_Block_Extension_Application extends LuxxPDF_Core_Image_Gif_Block_Extension_AbstractExtension
{
    /**
     * The application name.
     *
     * @var string
     */
    public $applicationName;

    /**
     * The application authentication code.
     *
     * @var string
     */
    public $applicationAuthenticationCode;

    /**
     * The given application data.
     *
     * @var string
     */
    public $applicationData;

    /**
     * @inheritdoc
     */
    protected function _readBody(LuxxPDF_Core_Image_Gif_Reader_Sequence $reader)
    {
        $this->applicationName = $reader->readBytes(8);
        $this->applicationAuthenticationCode = $reader->readBytes(3);

        if ($this->applicationName === false || $this->applicationAuthenticationCode === false) {
            throw new LuxxPDF_Core_Image_Exception('Cannot read application block.');
        }

        $reader->readUntilEndOfStream();
        $this->applicationData = $reader->readBytes($reader->getBufferLength());
    }
}