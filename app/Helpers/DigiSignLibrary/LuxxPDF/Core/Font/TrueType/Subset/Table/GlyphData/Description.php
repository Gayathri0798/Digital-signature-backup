<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Description.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class is a generic representation of the glyph description in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/glyf.htm#glyphHeaders} for more details.
 *
 * @see LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Glyph::getDescription()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
abstract class LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData_Description
{
    /**
     * The glyph data table.
     *
     * @var LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData
     */
    protected $_glyf;

    /**
     * The original description.
     *
     * @var LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description
     */
    protected $_description;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData $glyf
     * @param LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description $description
     */
    public function __construct(
        LuxxPDF_Core_Font_TrueType_Subset_Table_GlyphData $glyf,
        LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description $description
    )
    {
        $this->_glyf = $glyf;
        $this->_description = $description;
    }

    /**
     * Gets the original description.
     *
     * @return LuxxPDF_Core_Font_TrueType_Table_GlyphData_Description
     */
    public function getOrigin()
    {
        return $this->_description;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        $this->_description->cleanUp();
        $this->_glyf = null;
    }

    /**
     * Writes the description.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    abstract public function write(LuxxPDF_Core_Writer_WriterInterface $writer);
}