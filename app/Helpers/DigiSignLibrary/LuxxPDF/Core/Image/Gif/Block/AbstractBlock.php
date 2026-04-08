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
 * Class representing any block inside of a GIF.
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
abstract class LuxxPDF_Core_Image_Gif_Block_AbstractBlock
{
    /**
     * Creates a new block instance (extension or image descriptor).
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     * @return bool|LuxxPDF_Core_Image_Gif_Block_Extension_Application|LuxxPDF_Core_Image_Gif_Block_Extension_Comment|LuxxPDF_Core_Image_Gif_Block_Extension_GraphicControl|LuxxPDF_Core_Image_Gif_Block_Extension_PlainText|LuxxPDF_Core_Image_Gif_Block_ImageDescriptor
     * @throws LuxxPDF_Core_Image_Exception
     */
    public static function createExtensionOrImageDescriptor(LuxxPDF_Core_Reader_Binary $reader)
    {
        $introducer = $reader->readUInt8();

        switch ($introducer) {
            case 0x21:
                return LuxxPDF_Core_Image_Gif_Block_Extension_AbstractExtension::createExtension($reader);
            case 0x2C:
                return new LuxxPDF_Core_Image_Gif_Block_ImageDescriptor($reader);
        }

        return $introducer === 0x3B;
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     */
    abstract public function __construct(LuxxPDF_Core_Reader_Binary $reader);
}