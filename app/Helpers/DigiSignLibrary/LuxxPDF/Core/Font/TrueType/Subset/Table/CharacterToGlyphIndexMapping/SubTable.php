<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: SubTable.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class is a generic representation of a "cmap" subtable in a sub-setting context.
 *
 * @see LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping::setSubTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
abstract class LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_SubTable implements Countable
{
    /**
     * The mapping.
     *
     * @var array
     */
    protected $_mapping = [];

    /**
     * The language of the cmap subtable.
     *
     * @var int
     */
    protected $_language;

    /**
     * The constructor.
     *
     * @param int $language
     */
    public function __construct($language)
    {
        $this->_language = $language;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        $this->_mapping = null;
        $this->_language = null;
    }

    /**
     * Add/Change a mapping in the subtable.
     *
     * @param int $charCode
     * @param int $index
     */
    public function setGlyphIndex($charCode, $index)
    {
        $this->_mapping[$charCode] = $index;
    }

    /**
     * Returns the language.
     *
     * @return int
     */
    public function getLanguage()
    {
        return $this->_language;
    }

    /**
     * Gets the size of the mapping.
     *
     * @return int
     */
    public function count()
    {
        return count($this->_mapping);
    }

    /**
     * Returns the sub table format
     *
     * @return int
     */
    abstract public function getFormat();

    /**
     * Writes the sub table.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    abstract public function write(LuxxPDF_Core_Writer_WriterInterface $writer);
}
