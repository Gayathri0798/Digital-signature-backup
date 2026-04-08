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
 * Class representing a GIF image
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Gif extends LuxxPDF_Core_Image
{
    /**
     * The GIF reader.
     *
     * @var LuxxPDF_Core_Image_Gif_Reader
     */
    private $_reader;

    /**
     * The given frames.
     *
     * @var LuxxPDF_Core_Image_Gif_Frame[]
     */
    private $_frames;

    /**
     * The frame that will get rendered when calling toXObject().
     *
     * @var int
     */
    private $_frame = 0;

    /**
     * Returns the total number of available frames.
     *
     * @return int
     */
    public function getFrameCount()
    {
        return count($this->_frames);
    }

    /**
     * Sets the active frame.
     *
     * @param int $value Numbering starts by zero.
     * @throws LuxxPDF_Core_Image_Exception
     */
    public function setFrame($value)
    {
        if (!isset($this->_frames[$value])) {
            throw new LuxxPDF_Core_Image_Exception('Frame index out of range.');
        }

        $this->_frame = $value;
    }

    /**
     * Get the active frame.
     *
     * @return int
     */
    public function getFrame()
    {
        return $this->_frame;
    }

    /**
     * Processes the image data.
     *
     * @throws LuxxPDF_Core_Image_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    protected function _process()
    {
        $this->_binaryReader->reset(0, 10);
        $this->_reader = new LuxxPDF_Core_Image_Gif_Reader($this->_binaryReader);
        $this->_frames = $this->_reader->createFrames();
        $this->_width = $this->_reader->screenDescriptor->width;
        $this->_height = $this->_reader->screenDescriptor->height;
    }

    /**
     * Converts an image to an external object.
     *
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_XObject_Image
     * @throws LuxxPDF_Core_Image_Exception
     */
    public function toXObject(LuxxPDF_Core_Document $document)
    {
        if (!isset($this->_frames[$this->_frame])) {
            throw new LuxxPDF_Core_Image_Exception('Frame index out of range.');
        }

        return $this->_frames[$this->_frame]->toXObject($document);
    }
}