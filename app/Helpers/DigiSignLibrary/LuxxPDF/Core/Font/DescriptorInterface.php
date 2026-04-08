<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: DescriptorInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface for fonts with a font descriptor.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
interface LuxxPDF_Core_Font_DescriptorInterface
{
    /**
     * Get the font descriptor object of this font.
     *
     * @return LuxxPDF_Core_Font_Descriptor
     */
    public function getFontDescriptor();
}