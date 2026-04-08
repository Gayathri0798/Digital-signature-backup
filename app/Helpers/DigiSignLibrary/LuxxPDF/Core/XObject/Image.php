<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Image.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing an Image XObject
 *
 * 
 * 
 * 
 * 
 */
class LuxxPDF_Core_XObject_Image extends LuxxPDF_Core_XObject
{
    /**
     * Create an image xobject by a reader object.
     * 
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_Reader_ReaderInterface $reader
     * @return LuxxPDF_Core_XObject_Image
     */
    static public function create(
        LuxxPDF_Core_Document $document,
        LuxxPDF_Core_Reader_ReaderInterface $reader
    )
    {
        $image = LuxxPDF_Core_Image::get($reader);
        return $image->toXObject($document);
    }
    
    /**
     * Get the height of the image.
     * 
     * @param float $width To get the height in relation to a width value keeping the aspect ratio
     * @return float
     */
    public function getHeight($width = null)
    {
        $dict = $this->_indirectObject->ensure()->getValue();
        
        $height = $dict->getValue('Height')->getValue();
        if (null === $width) {
            return $height;
        }
        
        return $width * $height / $this->getWidth();
    }
    
    /**
     * Get the width of the image.
     * 
     * @param float $height To get the width in relation to a height value keeping the aspect ratio
     * @return float
     */
    public function getWidth($height = null)
    {
        $dict = $this->_indirectObject->ensure()->getValue();

        $width = $dict->getValue('Width')->getValue();
        if (null === $height) {
            return $width;
        }
        
        return $height * $width / $this->getHeight();
    }

    /**
     * Get the color space of this image.
     *
     * @param bool $pdfValue
     * @return LuxxPDF_Core_ColorSpace|LuxxPDF_Core_ColorSpace_DeviceCmyk|LuxxPDF_Core_ColorSpace_DeviceGray|LuxxPDF_Core_ColorSpace_DeviceRgb|LuxxPDF_Core_ColorSpace_IccBased|LuxxPDF_Core_ColorSpace_Separation|string
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function getColorSpace($pdfValue = false)
    {
        $dict = $this->_indirectObject->ensure()->getValue();

        $colorSpace = $dict->getValue('ColorSpace');
        if ($colorSpace) {
            if ($pdfValue) {
                return $colorSpace->ensure();
            }

            return LuxxPDF_Core_ColorSpace::createByDefinition($colorSpace);
        }

        throw new LuxxPDF_Exception_NotImplemented('Resolving of color space from JPEG2000 data is not implemented.');
    }

    /**
     * Get the number of bits used to represen each colour component.
     *
     * @return bool|int
     */
    public function getBitsPerComponent()
    {
        $dict = $this->_indirectObject->ensure()->getValue();

        $bitsPerComponent = $dict->getValue('BitsPerComponent');
        if ($bitsPerComponent) {
            return (int)$bitsPerComponent->ensure()->getValue();
        }

        return false;
    }

    /**
     * Draw the external object on the canvas.
     *
     * @param LuxxPDF_Core_Canvas $canvas
     * @param float $x
     * @param float $y
     * @param float $width
     * @param float $height
     * @return void
     */
    public function draw(LuxxPDF_Core_Canvas $canvas, $x = 0., $y = 0., $width = null, $height = null)
    {
    	$canvas->saveGraphicState();
    	if ($width === null) {
            $width = $this->getWidth($height);
        }
    	if ($height === null) {
            $height = $this->getHeight($width);
        }
    
    	$canvas->addCurrentTransformationMatrix($width, 0, 0, $height, $x, $y);
    	$canvas->drawXObject($this);
    	$canvas->restoreGraphicState();
    }
}