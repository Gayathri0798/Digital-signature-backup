<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Identity.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Font subsetting class used for identity encoding (more bytes).
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_File_Identity extends LuxxPDF_Core_Font_TrueType_Subset_File
{
    /**
     * The glyf table.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData
     */
    private $_glyf;

    /**
     * A cmap sub table, in order to get the glyph ids.
     *
     * @var LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SubTable
     */
    private $_cmapOriginSubTable;

    /**
     * The glyph id to char code mapping.
     *
     * @var array
     */
    private $_mapping = [];

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_File $font
     * @throws LuxxPDF_Core_Font_Exception
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_File $font)
    {
        parent::__construct($font);

        $this->_glyf = $this->getTable(LuxxPDF_Core_Font_TrueType_Table_Tags::GLYF);
        /**
         * @var LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping $cmap
         */
        $cmap = $this->getTable(LuxxPDF_Core_Font_TrueType_Table_Tags::CMAP);

        if ($cmap->getOriginalTable()->hasSubTable(3, 10)) {
            $this->_cmapOriginSubTable = $cmap->getOriginalTable()->getSubTable(3, 10);
        } else {
            $this->_cmapOriginSubTable = $cmap->getOriginalTable()->getSubTable(3, 1);
        }

        if ($this->_cmapOriginSubTable === null || $this->_cmapOriginSubTable === false) {
            throw new LuxxPDF_Core_Font_Exception(
                'Encoding table (3, 1 or 3, 10) is required but not available in this font.'
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function cleanUp()
    {
        parent::cleanUp();
        $this->_glyf = null;
        $this->_cmapOriginSubTable = null;
        $this->_mapping = null;
    }

    /**
     * @inheritdoc
     */
    public function addCharCode($charCode)
    {
        if (!isset($this->_mapping[$charCode])) {
            $glyphId = $this->_glyf->registerGlyph(
            // get the origin glyph
                $this->_cmapOriginSubTable->getGlyphIndex($charCode)
            );

            $this->_mapping[$charCode] = $glyphId;
        }

        return $this->_mapping[$charCode];
    }

    /**
     * @inheritdoc
     */
    public function addChar($char)
    {
        $glyphId = $this->addCharCode(LuxxPDF_Core_Encoding::utf16BeToUnicodePoint($char));

        return LuxxPDF_Core_BitConverter::formatToUInt16($glyphId);
    }

    /**
     * @inheritdoc
     */
    public function _prepareSubset()
    {
        parent::_prepareSubset();

        $this->_tables[LuxxPDF_Core_Font_TrueType_Table_Tags::CMAP]->cleanUp();
        unset($this->_tables[LuxxPDF_Core_Font_TrueType_Table_Tags::CMAP]);
    }
}
