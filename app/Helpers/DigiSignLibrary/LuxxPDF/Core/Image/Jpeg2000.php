<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Jpeg2000.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing an JPEG2000 image
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Jpeg2000 extends LuxxPDF_Core_Image
{
    /**
     * Whether opacity is availbel or not.
     *
     * @var bool
     */
    protected $_opacityAvailable = false;

    /**
     * Process the image data.
     *
     * @see LuxxPDF_Core_Image::_process()
     * @throws LuxxPDF_Core_Image_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    protected function _process()
    {
        // Check the Signature box
        $this->_binaryReader->reset(0, 12);
        $signature = $this->_binaryReader->readBytes(12);
        if ($signature !== "\x00\x00\x00\x0C\x6A\x50\x20\x20\x0D\x0A\x87\x0A") {
            throw new LuxxPDF_Core_Image_Exception('Invalid JPEG 2000 Signature box.');
        }
        
        $boxLength = 0;
        $boxType = '';
        
        $this->_readBoxHeader($boxLength, $boxType);
        if ($boxType !== 'ftyp') {
            throw new LuxxPDF_Core_Image_Exception('File Type box expected.');
        }
        
        // Let's get the JP2 Header box
        $found = false;
        while ($boxLength > 0 && !$found) {
            $this->_binaryReader->skip($boxLength - 8);
            $this->_readBoxHeader($boxLength, $boxType);
            
            if ($boxType === 'jp2h') {
                $found = true;
            }
        }
        
        if (false === $found) {
            throw new LuxxPDF_Core_Image_Exception('JP2 Header box expected.');
        }
        
        // Read the Image Header box
        $this->_readBoxHeader($boxLength, $boxType);
        if ($boxType !== 'ihdr') {
            throw new LuxxPDF_Core_Image_Exception('Image Header box expected.');
        }
        
        $this->_height = $this->_binaryReader->readUInt32();
        $this->_width = $this->_binaryReader->readUInt32();

        $numberOfComponents = $this->_binaryReader->readUInt16();

        $this->_bitsPerComponent = $this->_binaryReader->readUInt8() - 1;
        //skip the rest of the ihdr box
        $this->_binaryReader->skip($boxLength-8-11);
        
        $found = false;
        while (false !== $this->_binaryReader->getReader()->ensureContent()) {
            
            $this->_readBoxHeader($boxLength, $boxType);
            if ($boxType === 'cdef') {
                $found = true;
                break;
            }
        
            if (!$boxLength) {
                break;
            }
            
            $this->_binaryReader->skip($boxLength - 8);
        }
        $colorspace = 0;
        if ($found === true) {
            for (; $numberOfComponents > 0; $numberOfComponents--) {
                $this->_binaryReader->skip(4); // N & Cn
                $type = $this->_binaryReader->readUInt16();
                if ($type == 0) {
                    $colorspace++;
                }
            }
        }
        $this->_colorSpace = $colorspace;
    }

    /**
     * Reads the header information for the following box.
     *
     * @param mixed $boxLength The BoxLength will be written in this variable.
     * @param mixed $boxType The BoxType will be written in this variable.
     * @throws LuxxPDF_Exception_NotImplemented
     */
    protected function _readBoxHeader(&$boxLength, &$boxType)
    {
        $boxLength = $this->_binaryReader->readUInt32();
        $boxType = $this->_binaryReader->readBytes(4);
        
        // XLBox should be used
        if ($boxLength == 1) {
            // XLBox is a 64bit integer
            throw new LuxxPDF_Exception_NotImplemented('Handling of 64bit integers for JPEG 2000 parsing is not implemented yet.');
        }
    }
    
    /**
     * Converts the JPEG 2000 image to an external object.
     *
     * @see LuxxPDF_Core_Image::toXObject()
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_XObject_Image
     */
    public function toXObject(LuxxPDF_Core_Document $document)
    {
        $colorSpace = 'DeviceRGB';

        switch ($this->getColorSpace()) {
            case 1:
                $colorSpace = 'DeviceGray';
                break;
            case 3:
                $colorSpace = 'DeviceRGB';
                break;
            case 4:
                $colorSpace = 'DeviceCMYK';
                break;
        }

        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('Type', new LuxxPDF_Core_Type_Name('XObject', true));
        $dictionary->offsetSet('Subtype', new LuxxPDF_Core_Type_Name('Image', true));
        $dictionary->offsetSet('Width', new LuxxPDF_Core_Type_Numeric($this->getWidth()));
        $dictionary->offsetSet('Height', new LuxxPDF_Core_Type_Numeric($this->getHeight()));
        $dictionary->offsetSet('BitsPerComponent', new LuxxPDF_Core_Type_Numeric($this->getBitsPerComponent()));
        $dictionary->offsetSet('ColorSpace', new LuxxPDF_Core_Type_Name($colorSpace));

        if ($this->_opacityAvailable) {
            $dictionary->offsetSet('SMaskInData', new LuxxPDF_Core_Type_Numeric(1));
        }
        
        // Length -> will be set automatically
        $dictionary->offsetSet('Filter', new LuxxPDF_Core_Type_Name('JPXDecode', true));
        
        $streamContent = new LuxxPDF_Core_Writer();
        $this->_binaryReader->getReader()->copyTo($streamContent);
        $stream = new LuxxPDF_Core_Type_Stream($dictionary, (string)$streamContent);
        unset($streamContent);
        
        $object = $document->createNewObject($stream);
        
        return new LuxxPDF_Core_XObject_Image($object);
    }
}