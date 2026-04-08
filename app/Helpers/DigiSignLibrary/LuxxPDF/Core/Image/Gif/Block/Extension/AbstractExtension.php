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
 * Class representing any extension inside of a GIF.
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
abstract class LuxxPDF_Core_Image_Gif_Block_Extension_AbstractExtension extends LuxxPDF_Core_Image_Gif_Block_AbstractBlock
{
    /**
     * Creates an extension block instance.
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     * @return LuxxPDF_Core_Image_Gif_Block_Extension_PlainText|LuxxPDF_Core_Image_Gif_Block_Extension_Application|LuxxPDF_Core_Image_Gif_Block_Extension_Comment|LuxxPDF_Core_Image_Gif_Block_Extension_GraphicControl
     * @throws LuxxPDF_Core_Image_Exception
     */
    public static function createExtension(LuxxPDF_Core_Reader_Binary $reader)
    {
        $extensionType = $reader->readUInt8();

        switch ($extensionType) {
            case 0x01:
                return new LuxxPDF_Core_Image_Gif_Block_Extension_PlainText($reader);
            case 0xFF:
                return new LuxxPDF_Core_Image_Gif_Block_Extension_Application($reader);
            case 0xFE:
                return new LuxxPDF_Core_Image_Gif_Block_Extension_Comment($reader);
            case 0xF9:
                return new LuxxPDF_Core_Image_Gif_Block_Extension_GraphicControl($reader);
            default:
                throw new LuxxPDF_Core_Image_Exception(sprintf('Unknown GIF extension type: %02x', $extensionType));
        }
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     * @throws LuxxPDF_Core_Image_Exception
     */
    public function __construct(LuxxPDF_Core_Reader_Binary $reader)
    {
        $sequence = new LuxxPDF_Core_Image_Gif_Reader_Sequence($reader);

        $this->_readBody($sequence);
        $sequence->readUntilEndOfStream();
    }

    /**
     * Reads the content of the extension.
     *
     * @param LuxxPDF_Core_Image_Gif_Reader_Sequence $reader
     */
    abstract protected function _readBody(LuxxPDF_Core_Image_Gif_Reader_Sequence $reader);
}