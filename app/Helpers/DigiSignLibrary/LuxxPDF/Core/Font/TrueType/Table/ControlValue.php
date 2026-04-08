<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: ControlValue.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A class representing the Control Value Table (cvt ) in a TrueType file.
 * https://www.microsoft.com/typography/otspec/cvt.htm
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_ControlValue extends LuxxPDF_Core_Font_TrueType_Table
{
    /**
     * The tag name of this class
     *
     * @var string
     */
    const TAG = LuxxPDF_Core_Font_TrueType_Table_Tags::CVT;

    /**
     * Get the entry count in this table.
     *
     * @return int
     */
    public function getCount()
    {
        return $this->getRecord()->getLength() / 2;
    }

    /**
     * Get a value from this table.
     *
     * @param integer $index
     * @return integer
     */
    public function getValue($index)
    {
        $record = $this->getRecord();
        $reader = $record->getFile()->getReader();
        $offset = $record->getOffset();

        return $reader->readInt16($offset + $index * 2);
    }
}