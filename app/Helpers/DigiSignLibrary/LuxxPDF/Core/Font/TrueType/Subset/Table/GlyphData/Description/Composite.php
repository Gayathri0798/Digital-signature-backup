<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Composite.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the description of a composite glyph in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/glyf.htm#compositeGlyphDescription} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description_Composite getOrigin()
 * @property LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description_Composite $_description
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description_Composite
    extends LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description
{
    /**
     * Writes the description and update the glyph ids.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $rawData = $this->_description->getRawComponentsData();

        foreach ($rawData['components'] as $raw) {
            $writer->write(
                // flags
                $raw[0] .
                // append the updated glyphId
                LuxxPDF_Core_BitConverter::formatToUInt16(
                    $this->_glyf->getNewGlyphId(
                        LuxxPDF_Core_BitConverter::formatFromUInt16($raw[1])
                    )
                ) .
                // additional data
                $raw[2]
            );
        }

        $writer->write($rawData['instructions']);
    }
}
