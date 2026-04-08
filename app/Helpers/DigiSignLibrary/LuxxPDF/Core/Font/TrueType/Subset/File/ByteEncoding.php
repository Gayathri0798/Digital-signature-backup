<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: ByteEncoding.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Font subsetting class used for single byte encoding.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_File_ByteEncoding extends LuxxPDF_Core_Font_TrueType_Subset_File
{
    /**
     * The glyf table.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData
     */
    private $_glyf;

    /**
     * The origin cmap subtable.
     *
     * @var LuxxPDF_Core_Font_TrueType_Table_CharacterToGlyphIndexMapping_SubTable
     */
    private $_cmapOriginSubTable;

    /**
     * The resulting cmap subtable.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_ByteEncoding
     */
    private $_cmapTargetSubTable;

    /**
     * The char code to glyph id mapping.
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

        $this->_cmapTargetSubTable =
            new LuxxPDF_Core_Font_TrueType_Subset_Table_CharacterToGlyphIndexMapping_ByteEncoding(
                $this->_cmapOriginSubTable->getLanguage()
            );

        $cmap->setSubTable(
            1, 0,
            $this->_cmapTargetSubTable
        );
    }

    /**
     * @inheritdoc
     */
    public function cleanUp()
    {
        parent::cleanUp();
        $this->_cmapTargetSubTable->cleanUp();
        $this->_cmapTargetSubTable = null;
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

            // not a 1 to 1 mapping, because multiple chars can map to the same glyf.
            $newCharCode = count($this->_mapping) + 1;

            // register the updated glyph-location and register the glyph
            $this->_cmapTargetSubTable->setGlyphIndex($newCharCode, $glyphId);
            $this->_mapping[$charCode] = $newCharCode;
        }

        return $this->_mapping[$charCode];
    }

    /**
     * @inheritdoc
     */
    public function addChar($char)
    {
        $newCharCode = $this->addCharCode(LuxxPDF_Core_Encoding::utf16BeToUnicodePoint($char));
        return chr($newCharCode);
    }
}
