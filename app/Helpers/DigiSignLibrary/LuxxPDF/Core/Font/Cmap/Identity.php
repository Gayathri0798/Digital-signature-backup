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
 * A class representing a Identity CMAP.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_Cmap_Identity implements LuxxPDF_Core_Font_Cmap_CmapInterface
{
    /**
     * Do a reverse lookup.
     *
     * @param string $dest
     * @return bool|mixed
     */
    public function reverseLookup($dest)
    {
        return $dest;
    }

    /**
     * Do a reverse CID lookup.
     *
     * @param string $dest
     * @return bool|mixed
     */
    public function reverseCidLoopkup($dest)
    {
        return LuxxPDF_Core_Encoding::unicodePointToUtf16Be($dest);
    }

    /**
     * Lookup a unicode value.
     *
     * @param string $src
     * @return bool|number|string
     */
    public function lookup($src)
    {
        // Identity maps only UTF-16 character codes.
        if (strlen($src) < 2 || LuxxPDF_Core_Encoding::strlen($src, 'UTF-16BE') < 1) {
            return false;
        }

        return $src;
    }

    /**
     * Lookup for a CID.
     *
     * @param string $src
     * @return bool|number|string
     */
    public function lookupCid($src)
    {
        return hexdec(LuxxPDF_Core_Type_HexString::str2hex($src));
    }
}