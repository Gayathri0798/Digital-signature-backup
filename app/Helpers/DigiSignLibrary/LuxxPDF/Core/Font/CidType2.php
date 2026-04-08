<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: CidType2.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a Type 2 CID font
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_CidType2 extends LuxxPDF_Core_Font_Cid
{
    /**
     * Get the mapping from CIDs to glyph indices.
     *
     * @return string
     */
    public function getCidToGidMap()
    {
        if (!$this->_dictionary->offsetExists('CIDToGIDMap')) {
            return 'Identity';
        }

        $value = $this->_dictionary->offsetGet('CIDToGIDMap')->ensure();

        if ($value instanceof LuxxPDF_Core_Type_Stream) {
            return $value->getStream();
        } else {
            return $value->getValue();
        }
    }
}