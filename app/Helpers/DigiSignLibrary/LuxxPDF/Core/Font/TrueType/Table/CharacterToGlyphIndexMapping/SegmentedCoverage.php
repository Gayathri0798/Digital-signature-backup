<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: SegmentedCoverage.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A class representing a subtable "Format 12: Segmented coverage".
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SegmentedCoverage extends
    LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SubTable
{
    /**
     * The entries of this subtable
     *
     * @var array
     */
    protected $_entries = [
        'format' => [0, LuxxPDF_Core_BitConverter::USHORT],
        'length' => [4, LuxxPDF_Core_BitConverter::ULONG],
        'language' => [8, LuxxPDF_Core_BitConverter::ULONG],
        'nGroups' => [12, LuxxPDF_Core_BitConverter::ULONG],
    ];

    /**
     * The groups
     *
     * @var array
     */
    protected $_groups = [];

    /**
     * Last groups accessed
     *
     * @var integer
     */
    protected $_lastGroup = 0;

    /**
     * Get the number of groups.
     *
     * @return integer
     */
    public function getNGroups()
    {
        return $this->_get('nGroups');
    }

    /**
     * Get the glyph index by a character code.
     *
     * @param integer $charCode
     * @return integer
     */
    public function getGlyphIndex($charCode)
    {
        foreach ($this->_groups AS $group) {
            if ($charCode >= $group[0] && $charCode <= $group[1]) {
                return ($charCode - $group[0]) + $group[2];
            }
        }

        $record = $this->_record;
        $reader = $record->getFile()->getReader();

        // endCode offset
        $offset = $record->getOffset() + 16 + ($this->_lastGroup * 12);
        $reader->reset($offset, (20 * 3) * 12);

        for ($nGroups = $this->getNGroups(); $this->_lastGroup < $nGroups;) {
            $group = [$reader->readUInt32(), $reader->readUInt32(), $reader->readUInt32()];
            $this->_groups[] = $group;
            $this->_lastGroup++;

            if ($charCode >= $group[0] && $charCode <= $group[1]) {
                return ($charCode - $group[0]) + $group[2];
            }
        }

        return 0;
    }
}