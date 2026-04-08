<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Glyph.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents a glyph in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/glyf.htm#glyphHeaders} for more details.
 *
 * @see LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData::getGlyph()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Glyph
{
    /**
     * The original glyph.
     *
     * @var LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph
     */
    protected $_glyph;

    /**
     * The "glyf" table.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData
     */
    protected $_glyfTable;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData $glyf
     * @param LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph $glyph
     */
    public function __construct(
        LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData $glyf,
        LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph $glyph
    )
    {
        $this->_glyfTable = $glyf;
        $this->_glyph = $glyph;
    }

    /**
     * Gets the original Glyph.
     *
     * @return LuxxPDF_Core_Font_TrueType_Table_GlyphData_Glyph
     */
    public function getOrigin()
    {
        return $this->_glyph;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        if ($this->_glyph !== null) {
            $this->_glyph->cleanUp();
        }
        $this->_glyfTable = null;
        $this->_glyph = null;
    }

    /**
     * Gets the description.
     *
     * @return LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description
     */
    public function getDescription()
    {
        $description = $this->_glyph->getDescription();

        if ($description instanceof LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description_Composite) {
            return new LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description_Composite(
                $this->_glyfTable,
                $description
            );
        }

        return new LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description_Simple(
            $this->_glyfTable,
            $description
        );
    }

    /**
     * Writes the glyph.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $writer->write($this->_glyph->getRawHeader());

        $description = $this->getDescription();
        $description->write($writer);
        $description->cleanUp();
    }
}