<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Trimmed.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A class representing a subtable "Format 6: Trimmed table mapping".
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_Trimmed extends
    LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SubTable
{
    /**
     * The entries in this subtable
     *
     * @var array
     */
    protected $_entries = [
        'format' => [0, LuxxPDF_Core_BitConverter::USHORT],
        'length' => [2, LuxxPDF_Core_BitConverter::USHORT],
        'language' => [4, LuxxPDF_Core_BitConverter::USHORT],
        'firstCode' => [6, LuxxPDF_Core_BitConverter::USHORT],
        'entryCount' => [8, LuxxPDF_Core_BitConverter::USHORT]
    ];

    /**
     * Get the first character code of subrange.
     *
     * @return integer
     */
    public function getFirstCode()
    {
        return $this->_get('firstCode');
    }

    /**
     * Get the number of character codes in subrange.
     *
     * @return integer
     */
    public function getEntryCount()
    {
        return $this->_get('entryCount');
    }

    /**
     * Get the glyph index by a character code.
     *
     * @param integer $charCode
     * @return integer
     */
    public function getGlyphIndex($charCode)
    {
        $record = $this->_record;
        $reader = $record->getFile()->getReader();
        $firstCode = $this->getFirstCode();
        $entryCount = $this->getEntryCount();

        if ($charCode < $firstCode || $charCode > ($firstCode + $entryCount)) {
            return 0;
        }

        $offset = $record->getOffset() + 10 + ($charCode - $firstCode) * 2;

        return $reader->readUInt16($offset);
    }
}