<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Type1.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class for Type1 fonts
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_Type1
    extends LuxxPDF_Core_Font_Simple
    implements LuxxPDF_Core_Font_Glyph_Collection_CollectionInterface, LuxxPDF_Core_Font_DescriptorInterface
{
    /**
     * The font descriptor object
     *
     * @var LuxxPDF_Core_Font_Descriptor
     */
    protected $_fontDescriptor;

    /**
     * Glyph widths
     *
     * @var array
     */
    protected $_widths;

    /**
     * The UTF-16BE unicode value for a substitute character
     *
     * @var null|string
     */
    protected $_substituteCharacter = null;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_IndirectObjectInterface|LuxxPDF_Core_Type_Dictionary $indirectObjectOrDictionary
     * @throws LuxxPDF_Core_Font_Exception
     */
    public function __construct($indirectObjectOrDictionary)
    {
        $dictionary = $indirectObjectOrDictionary->ensure();
        foreach (['FirstChar', 'LastChar', 'Widths', 'FontDescriptor'] AS $key) {
            if (!$dictionary->offsetExists($key)) {
                throw new LuxxPDF_Core_Font_Exception(sprintf('Missing "%s" entry in font dictionary.', $key));
            }
        }

        parent::__construct($indirectObjectOrDictionary);
    }

    /**
     * Get the font descriptor object.
     *
     * @return LuxxPDF_Core_Font_Descriptor
     */
    public function getFontDescriptor()
    {
        if (null === $this->_fontDescriptor) {
            $this->_fontDescriptor = new LuxxPDF_Core_Font_Descriptor(
                $this->_dictionary->offsetGet('FontDescriptor')->getValue()
            );
        }

        return $this->_fontDescriptor;
    }

    /**
     * Get the font name.
     *
     * @return string
     */
    public function getFontName()
    {
        return $this->_dictionary->offsetGet('BaseFont')->ensure()->getValue();
    }

    /**
     * Get the font family.
     *
     * @return string
     */
    public function getFontFamily()
    {
        return $this->getFontDescriptor()->getFontFamily();
    }

    /**
     * Checks if the font is bold.
     *
     * @return boolean
     */
    public function isBold()
    {
        $fontWeight = $this->getFontDescriptor()->getFontWeight() ?: 400;
        return $fontWeight >= 700;
    }

    /**
     * Checks if the font is italic.
     *
     * @return boolean
     */
    public function isItalic()
    {
        return $this->getFontDescriptor()->getItalicAngle() != 0;
    }

    /**
     * Checks if the font is monospace.
     *
     * @return boolean
     */
    public function isMonospace()
    {
        return ($this->getFontDescriptor()->getFlags() & 1) == 1;
    }

    /**
     * Returns the font bounding box.
     *
     * @return array
     */
    public function getFontBBox()
    {
        return $this->getFontDescriptor()->getFontBBox();
    }

    /**
     * Returns the italic angle.
     *
     * @return float
     */
    public function getItalicAngle()
    {
        return $this->getFontDescriptor()->getItalicAngle();
    }

    /**
     * Returns the distance from baseline of highest ascender (Typographic ascent).
     *
     * @return float
     */
    public function getAscent()
    {
        return $this->getFontDescriptor()->getAscent();
    }

    /**
     * Returns the distance from baseline of lowest descender (Typographic descent).
     *
     * @return float
     */
    public function getDescent()
    {
        return $this->getFontDescriptor()->getDescent();
    }

    /**
     * Get the average glyph width.
     *
     * @param boolean $calculateIfUndefined
     * @return integer|float
     */
    public function getAvgWidth($calculateIfUndefined = false)
    {
        $default = LuxxPDF_Core_Font::getAvgWidth();
        $avgWidth = $this->getFontDescriptor()->getAvgWidth();
        if ($calculateIfUndefined && $default === $avgWidth) {
            return parent::getAvgWidth(true);
        }

        return $avgWidth;
    }

    /**
     * Get the max glyph width.
     *
     * @return integer|float
     */
    public function getMaxWidth()
    {
        return $this->getFontDescriptor()->getMaxWidth();
    }

    /**
     * Get the missing glyph width.
     *
     * @return integer|float
     */
    public function getMissingWidth()
    {
        return $this->getFontDescriptor()->getMissingWidth();
    }

    /**
     * Resolves the width values from the font descriptor and fills the {@link $_width}-array.
     */
    protected function _getWidths()
    {
        $firstChar = $this->_dictionary->offsetGet('FirstChar')->ensure()->toPhp();
        $lastChar = $this->_dictionary->offsetGet('LastChar')->ensure()->toPhp();

        $widths = [];
        /**
         * @var LuxxPDF_Core_Type_Array $widthsArray
         */
        $widthsArray = $this->_dictionary->offsetGet('Widths')->ensure();
        foreach ($widthsArray as $_width) {
            $widths[] = $_width->ensure()->toPhp();
        }

        $table = $this->_getCharCodesTable();
        if (false === $table) {
            $table = $this->_getEncodingTable();
        }

        $this->_widths = [];
        $this->_widthsByCharCode = [];

        for ($i = $firstChar; $i <= $lastChar; $i++) {
            $charCode = chr($i);
            if (isset($widths[$i - $firstChar])) {
                $width = $widths[$i - $firstChar];
            } else {
                $width = $this->getMissingWidth();
            }

            $this->_widthsByCharCode[$charCode] = $width;

            $utf16BeCodePoint = LuxxPDF_Core_Encoding::toUtf16Be($table, $charCode, false, true);
            if (!isset($this->_widths[$utf16BeCodePoint])) {
                $this->_widths[$utf16BeCodePoint] = $width;
            }
        }
    }

    /**
     * Get the width of a glyph/character.
     *
     * @see LuxxPDF_Core_Font::getGlyphWidth()
     * @param string $char
     * @param string $encoding The input encoding
     * @return float|int
     */
    public function getGlyphWidth($char, $encoding = 'UTF-16BE')
    {
        if (null === $this->_widths) {
            $this->_getWidths();
        }

        return parent::getGlyphWidth($char, $encoding);
    }

    /**
     * Get the width of a glpyh by its char code.
     *
     * @param string $charCode
     * @return float|int
     */
    public function getGlyphWidthByCharCode($charCode)
    {
        if (null === $this->_widthsByCharCode) {
            $this->_getWidths();
        }

        return parent::getGlyphWidthByCharCode($charCode);
    }

    /**
     * Get the base encoding of the font.
     *
     * If no BaseEncoding entry is available we use the
     * Standard encoding for now. This should be extended
     * to get the fonts build in encoding later.
     *
     * @return array
     */
    public function getBaseEncodingTable()
    {
        return LuxxPDF_Core_Encoding_Standard::$table;
    }
}