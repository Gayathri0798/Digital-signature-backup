<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: CollectionInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * An interface for glyph collections
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
interface LuxxPDF_Core_Font_Glyph_Collection_CollectionInterface
{
    /**
     * Get the glyph width of a single character.
     *
     * @param string $char The character
     * @param string $encoding The encoding of the character
     * @return float|bool
     */
    public function getGlyphWidth($char, $encoding = 'UTF-16BE');

    /**
     * Get the glyphs width of a string.
     *
     * @param string $chars The string
     * @param string $encoding The encoding of the characters
     * @return float|bool
     */
    public function getGlyphsWidth($chars, $encoding = 'UTF-16BE');
}