<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: SubTable.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * A class representing a subtable of a Character To Glyph Index Mapping Table.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SubTable extends LuxxPDF_Core_Font_TrueType_Table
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
    ];

    /**
     * Get the format of this subtable.
     *
     * @return integer
     */
    public function getFormat()
    {
        return $this->_get('format');
    }

    /**
     * Get the length of this subtable.
     *
     * @return integer
     */
    public function getLength()
    {
        return $this->_get('length');
    }

    /**
     * Get the language of this subtable.
     *
     * @return integer
     */
    public function getLanguage()
    {
        return $this->_get('language');
    }

    /** @noinspection PhpUnusedParameterInspection */
    /**
     * Get the glyph index by a character code.
     *
     * @param integer $charCode
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function getGlyphIndex($charCode)
    {
        throw new LuxxPDF_Exception_NotImplemented(
            'The mapping table (format ' . $this->getFormat() . ') is not implemented yet.'
        );
    }
}