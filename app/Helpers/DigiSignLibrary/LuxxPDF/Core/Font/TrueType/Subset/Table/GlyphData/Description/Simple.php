<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Simple.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the description of a simple glyph in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/glyf.htm#simpleGlyphDescription} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description_Simple getOrigin()
 * @property LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description_Simple $_description
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description_Simple
    extends LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description
{
    /**
     * @inheritdoc
    */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $writer->write($this->_description->getRawData());
    }
}