<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Type3.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing a Type3 font.
 *
 * This class is only useable by existing MMType1 fonts.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_Type3 extends LuxxPDF_Core_Font
    implements LuxxPDF_Core_Font_Glyph_Collection_CollectionInterface
{
    /**
     * The font name
     *
     * @var string
     */
    protected $_fontName;

    /**
     * The to unicode table.
     *
     * @var LuxxPDF_Core_Font_Cmap
     */
    protected $_toUnicodeTable;

    /**
     * The encoding table.
     *
     * @var array
     */
    protected $_encodingTable;

    /**
     * Glyph widths
     *
     * @var array
     */
    protected $_widths;

    /**
     * The font bounding box
     *
     * @var array
     */
    protected $_fontBBox;

	/**
	 * The average width of glyphs in the font.
	 *
	 * @var integer|float
	 */
	protected $_avgWidth;

    /**
     * The font matrix
     *
     * @var LuxxPDF_Core_Geometry_Matrix
     */
    protected $_fontMatrix;

	/**
	 * The font descriptor object
	 *
	 * @var LuxxPDF_Core_Font_Descriptor
	 */
	protected $_fontDescriptor;

    /**
     * @return LuxxPDF_Core_Font_Cmap|boolean
     * @throws LuxxPDF_Exception_NotImplemented
     * @internal
     */
    protected function _getCharCodesTable()
    {
        if (null === $this->_toUnicodeTable) {
            if ($this->_dictionary->offsetExists('ToUnicode')) {
                $toUnicodeStream = $this->_dictionary->getValue('ToUnicode')->ensure();

                $stream = $toUnicodeStream->getStream();
                $this->_toUnicodeTable = LuxxPDF_Core_Font_Cmap::create(new LuxxPDF_Core_Reader_String($stream));

                return $this->_toUnicodeTable;
            }
        } else {
            return $this->_toUnicodeTable;
        }

        return false;
    }

    /**
     * Get the encoding table based on the Encoding dictionary and it's Differences entry (if available).
     *
     * @return array
     */
    protected function _getEncodingTable()
    {
        if (null === $this->_encodingTable) {
            /* 1. Check for an existing encoding which
             *    overwrites the fonts build in encoding
             */
            $baseEncoding = false;
            $diff = [];

            if ($this->_dictionary->offsetExists('Encoding')) {
                $encoding = $this->_dictionary->offsetGet('Encoding')->ensure();
                if ($encoding instanceof LuxxPDF_Core_Type_Name) {
                    $baseEncoding = $encoding->getValue();
                    $diff = [];
                } else {
                    $baseEncoding = $encoding->offsetExists('BaseEncoding')
                        ? $encoding->offsetGet('BaseEncoding')->getValue()->toPhp()
                        : false;

                    $diff = $encoding->offsetExists('Differences')
                        ? $encoding->offsetGet('Differences')->getValue()->toPhp()
                        : [];
                }
            }

            if ($baseEncoding) {
                $baseEncoding = substr($baseEncoding, 0, strpos($baseEncoding, 'Encoding'));
                $className = 'LuxxPDF_Core_Encoding_' . $baseEncoding;
                $baseEncodingTable = call_user_func([$className, 'getTable']);
            } else {
                $baseEncodingTable = $this->getBaseEncodingTable();
            }

            $newBaseEncodingTable = [];

            $currentCharCode = null;
            foreach ($diff AS $value) {
                if (is_float($value) || is_int($value)) {
                    $currentCharCode = $value;
                    continue;
                }

                $utf16BeCodePoint = LuxxPDF_Core_Font_Glyph_List::byName($value);
                if ($utf16BeCodePoint !== '') {
                    $newBaseEncodingTable[$utf16BeCodePoint] = chr($currentCharCode);
                }
                $currentCharCode++;
            }

            foreach ($baseEncodingTable AS $key => $value) {
                if (!isset($newBaseEncodingTable[$key])) {
                    $newBaseEncodingTable[$key] = $value;
                }
            }

            $this->_encodingTable = $newBaseEncodingTable;

            // Try to get the "?" as substitute character
            $this->_substituteCharacter = LuxxPDF_Core_Encoding::fromUtf16Be($this->_encodingTable, "\x00\x3F", true);
        }

        return $this->_encodingTable;
    }

    /**
     * Get the font name.
     *
     * @return string
     */
    public function getFontName()
    {
        if (null === $this->_fontName) {
            if ($this->_dictionary->offsetExists('Name')) {
                $this->_fontName = $this->_dictionary->offsetGet('Name')->ensure()->getValue();
            } elseif ($this->_dictionary->offsetExists('BaseFont')) {
                $this->_fontName = $this->_dictionary->offsetGet('BaseFont')->ensure()->getValue();
            }
        }

        return $this->_fontName;
    }

    /**
     * Get the font family.
     *
     * @return false A type 3 font does not have a font family.
     */
    public function getFontFamily()
    {
        return false;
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
        try {
            return $this->getFontDescriptor()->getItalicAngle() != 0;
        } catch (LuxxPDF_Core_Font_Exception $e) {
            return false;
        }
    }

    /**
     * Checks if the font is monospace.
     *
     * @return boolean
     */
    public function isMonospace()
    {
        try {
            return ($this->getFontDescriptor()->getFlags() & 1) == 1;
        } catch (LuxxPDF_Core_Font_Exception $e) {
            return false;
        }
    }

    /**
     * Get the font matrix.
     *
     * @return LuxxPDF_Core_Geometry_Matrix
     * @throws LuxxPDF_Core_Exception
     */
    public function getFontMatrix()
    {
        if (null === $this->_fontMatrix) {
            $fontMatrix = $this->_dictionary->getValue('FontMatrix');
            if (!$fontMatrix) {
                throw new LuxxPDF_Core_Exception('No FontMatrix entry found!');
            }

            $fontMatrix = $fontMatrix->ensure()->toPhp();
            $this->_fontMatrix = new LuxxPDF_Core_Geometry_Matrix($fontMatrix);
        }

        return $this->_fontMatrix;
    }

    /**
     * Returns the font bounding box.
     *
     * @param boolean $recalc Set to true, to re-calculate the font bounding box by analysing the metrics of all
     *                        embedded glyphs.
     * @return array
     * @throws LuxxPDF_Core_Exception
     * @internal
     */
    public function getFontBBox($recalc = false)
    {
        if ($recalc) {
            if ($this->_fontBBox !== null) {
                return $this->_fontBBox;
            }

            $procs = $this->_dictionary->getValue('CharProcs')->ensure();
            $llx = $lly = $urx = $ury = 0;

            foreach ($procs AS $proc) {
                $stream = substr($proc->ensure()->getStream(), 0, 35);
                $parser = new LuxxPDF_Core_Parser_Content($stream);
                $parser->registerOperator('d0', static function($args) use (&$llx, &$lly, &$urx, &$ury) {
                    $urx = max($urx, $llx + $args[0]->getValue());
                    $ury = max($ury, $lly + $args[1]->getValue());
                });

                $parser->registerOperator('d1', static function($args) use (&$llx, &$lly, &$urx, &$ury) {
                    $llx = min($llx, $args[2]->getValue());
                    $lly = min($lly, $args[3]->getValue());
                    $urx = max($urx, $args[4]->getValue());
                    $ury = max($ury, $args[5]->getValue());
                });

                $parser->process();
            }

            $this->_fontBBox = [$llx, $lly, $urx, $ury];

            return $this->_fontBBox;
        }

        $fontBBox = $this->_dictionary->getValue('FontBBox');
        if (!$fontBBox) {
            throw new LuxxPDF_Core_Exception('No FontBBox entry found!');
        }

        return $fontBBox->ensure()->toPhp();
    }

	/**
	 * Get the font descriptor object.
	 *
	 * @return LuxxPDF_Core_Font_Descriptor
	 */
	public function getFontDescriptor()
	{
		if (null === $this->_fontDescriptor) {
			if ($this->_dictionary->offsetExists('FontDescriptor')) {
				$value = $this->_dictionary->offsetGet('FontDescriptor')->ensure();
			} else {
				$value = new LuxxPDF_Core_Type_Dictionary();
			}

			$this->_fontDescriptor = new LuxxPDF_Core_Font_Descriptor($value);
		}

		return $this->_fontDescriptor;
	}

    /**
     * Returns the italic angle.
     *
     * @return float
     */
    public function getItalicAngle()
    {
    	try {
        	return $this->getFontDescriptor()->getItalicAngle();
		} catch (LuxxPDF_Core_Font_Exception $e) {
    		return 0;
		}
    }

    /**
     * Returns the distance from baseline of highest ascender (Typographic ascent).
     *
     * @return float|false
     */
    public function getAscent()
    {
		return $this->getFontDescriptor()->getAscent();
    }

    /**
     * Returns the distance from baseline of lowest descender (Typographic descent).
     *
     * @return float
     * @throws LuxxPDF_Exception_NotImplemented
     * @internal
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
		if (null === $this->_avgWidth) {
			$avgWidth = $this->getFontDescriptor()->getAvgWidth();
			if ($calculateIfUndefined === false || ($calculateIfUndefined && $avgWidth !== parent::getAvgWidth())) {
                return $avgWidth;
            }

			if (null === $this->_widths) {
				$this->_getWidths();
			}

			$widths = array_filter($this->_widths);
			if (count($widths) === 0) {
				return $this->getMissingWidth();
			}

			$this->_avgWidth = array_sum($widths) / count($widths);
		}

		return $this->_avgWidth;
	}

	/**
	 * Get the max. glyph width.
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
        $widths = $this->_dictionary->offsetGet('Widths')->ensure()->toPhp();

        $table = $this->_getCharCodesTable();
        if ($table === false) {
            $table = $this->_getEncodingTable();
        }

        $this->_widths = [];
        $this->_widthsByCharCode = [];

        for ($i = $firstChar ; $i <= $lastChar; $i++) {
            $charCode = chr($i);
            $width = $widths[$i - $firstChar];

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
     * Converts char codes from the font specific encoding to another encoding.
     *
     * @param string $charCodes The char codes in the font specific encoding.
     * @param string $encoding The resulting encoding
     * @param bool $asArray
     * @return string|array
     */
    public function getCharsByCharCodes($charCodes, $encoding = 'UTF-8', $asArray = true)
    {
        $table = $this->_getCharCodesTable();
        if ($table === false) {
            $table = $this->_getEncodingTable();
        }

        $chars = LuxxPDF_Core_Encoding::toUtf16Be($table, $charCodes, false, true);

        if ($encoding !== 'UTF-16BE') {
            $chars = LuxxPDF_Core_Encoding::convert($chars, 'UTF-16BE', $encoding);
        }

        if ($asArray) {
            $chars = LuxxPDF_Core_Encoding::strSplit($chars, $encoding);
        }

        return $chars;
    }

    /**
     * Get the base encoding of the font.
     *
     * The base encoding for Type3 fonts is undefined but most readers/viewers use an ascii like table.
     *
     * @return array
     */
    public function getBaseEncodingTable()
    {
        $encoding = [];
        for ($key = 0; $key <= 255; $key++) {
            $utf16 = LuxxPDF_Core_Encoding::unicodePointToUtf16Be($key);
            $encoding[$utf16] = chr($key);
        }

        return $encoding;
    }
}