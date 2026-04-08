<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: GlyphData.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A class representing the Glyf Data Table (glyf) in a TrueType file.
 * https://www.microsoft.com/typography/otspec/glyf.htm
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_GlyphData extends LuxxPDF_Core_Font_TrueType_Table
{
    /**
     * The tag name of this class
     *
     * @var string
     */
    const TAG = LuxxPDF_Core_Font_TrueType_Table_Tags::GLYF;

    /**
     * Get a single glyph instance.
     *
     * @param $glyphId
     * @return bool|LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph
     */
    public function getGlyph($glyphId)
    {
        /**
         * @var LuxxPDF_Core_Font_TrueType_Table_MaximumProfile $maxpTable
         */
        $maxpTable = $this->_record->getFile()->getTable(LuxxPDF_Core_Font_TrueType_Table_Tags::MAXIMUM_PROFILE);
        $numGlyphs = $maxpTable->getNumGlyphs();

        if ($glyphId >= $numGlyphs) {
            throw new OutOfRangeException('Glyph id (' . $glyphId . ') out of range (max: ' . ($numGlyphs - 1) . ')');
        }

        /**
         * @var LuxxPDF_Core_Font_TrueType_Table_IndexToLocation $locaTable
         */
        $locaTable = $this->_record->getFile()->getTable(LuxxPDF_Core_Font_TrueType_Table_Tags::LOCA);

        $locationData = $locaTable->getLocations([$glyphId, $glyphId + 1]);
        $length = $locationData[$glyphId + 1] - $locationData[$glyphId];

        if ($length > 0) {
            return new LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph($this, $locationData[$glyphId], $length);
        } else {
            return false;
        }
    }
}