<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: CharacterToGlyphIndexMapping.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "cmap" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/cmap.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping
    extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The subtables.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_SubTable[][]
     */
    protected $_subtables = [];

    /**
     * The contructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping $table)
    {
        parent::__construct($table);
    }

    /**
     * Sets a subtable.
     *
     * @param int $platformId
     * @param int $encodingId
     * @param LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_SubTable $table
     */
    public function setSubTable(
        $platformId,
        $encodingId,
        LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_SubTable $table
    )
    {
        $this->_subtables[$platformId][$encodingId] = $table;
    }

    /**
     * Checks whether the table already contains the given subtable or not.
     *
     * @param int $plaformId
     * @param int $encodingId
     * @return bool
     */
    public function hasSubTable($plaformId, $encodingId)
    {
        return isset($this->_subtables[$plaformId][$encodingId]);
    }

    /**
     * Gets a subtable.
     *
     * @param int $platformId
     * @param int $encodingId
     * @return false|LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_SubTable
     */
    public function getSubTable($platformId, $encodingId)
    {
        if (isset($this->_subtables[$platformId][$encodingId])) {
            return $this->_subtables[$platformId][$encodingId];
        }

        return false;
    }

    /**
     * @inheritdoc
     */
    public function cleanUp()
    {
        foreach ($this->_subtables as $subtables) {
            foreach ($subtables as $subtable) {
                $subtable->cleanUp();
            }
        }
        unset($this->_subtables);
        parent::cleanUp();
    }

    /**
     * Gets the number of registered subtables.
     *
     * @return int
     */
    public function getNumTables()
    {
        $count = 0;
        foreach ($this->_subtables as $encodings) {
            $count += count($encodings);
        }

        return $count;
    }

    /**
     * @inheritdoc
     */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $numTables = $this->getNumTables();

        $offset = ($numTables * 8) + 4;

        $writer->write(LuxxPDF_Core_BitConverter::formatToUInt16(0)); // version
        $writer->write(LuxxPDF_Core_BitConverter::formatToUInt16($numTables));

        $encodingWriter = new LuxxPDF_Core_Writer_String();
        $encodingWriter->start();
        foreach ($this->_subtables as $platformId => $encodings) {
            foreach ($encodings as $encodingId => $table) {
                $writer->write(LuxxPDF_Core_BitConverter::formatToUInt16($platformId));
                $writer->write(LuxxPDF_Core_BitConverter::formatToUInt16($encodingId));

                $tmpPos = $encodingWriter->getPos();
                $table->write($encodingWriter);
                $writer->write(
                    LuxxPDF_Core_BitConverter::formatToUint32(
                         $offset + $tmpPos
                    )
                );
            }
        }
        $encodingWriter->finish();
        $writer->write($encodingWriter->getBuffer());
    }
}