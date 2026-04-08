<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Header.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "head" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/head.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_Header getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_Header extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_Header $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_Header $table)
    {
        parent::__construct($table);
    }

    /**
     * Sets the checksum adjustment.
     *
     * @param string $value
     */
    public function setCheckSumAdjustment($value)
    {
        $this->_changedData['checkSumAdjustment'] = $value;
    }

    /**
     * Set the font revision.
     *
     * Value comes from the font manufacturer.
     *
     * @param float $value
     */
    public function setRevision($value)
    {
        $this->_changedData['revision'] = $value;
    }

    /**
     * Set the modified time.
     *
     * Number of seconds since 12:00 midnight that started January 1st 1904 in GMT/UTC time zone.
     *
     * @param int $value
     */
    public function setModified($value)
    {
        $this->_changedData['modified'] = $value;
    }

    /**
     * Set the "loca" location format.
     *
     * 0 for short offsets (Offset16), 1 for long (Offset32).
     *
     * @see LuxxPDF_Core_Font_TrueType_Subset_Table_IndexToLocation::setFormat()
     * @param int $format
     */
    public function setIndexToLocFormat($format)
    {
        $this->_changedData['indexToLocFormat'] = $format;
    }

    /**
     * Set the xMin value.
     *
     * @param int $xMin
     */
    public function setXMin($xMin)
    {
        $this->_changedData['xMin'] = $xMin;
    }

    /**
     * Set the yMin value.
     *
     * @param int $yMin
     */
    public function setYMin($yMin)
    {
        $this->_changedData['yMin'] = $yMin;
    }

    /**
     * Set the xMax value.
     *
     * @param int $xMax
     */
    public function setXMax($xMax)
    {
        $this->_changedData['xMax'] = $xMax;
    }

    /**
     * Set the yMax value.
     *
     * @param int $yMax
     */
    public function setYMax($yMax)
    {
        $this->_changedData['yMax'] = $yMax;
    }

    /**
     * Get the bounding box.
     *
     * @return int[]
     */
    public function getBoundingBox()
    {
        return [
            isset($this->_changedData['xMin']) ? $this->_changedData['xMin'] : $this->getOriginalTable()->getXMin(),
            isset($this->_changedData['yMin']) ? $this->_changedData['yMin'] : $this->getOriginalTable()->getYMin(),
            isset($this->_changedData['xMax']) ? $this->_changedData['xMax'] : $this->getOriginalTable()->getXMax(),
            isset($this->_changedData['yMax']) ? $this->_changedData['yMax'] : $this->getOriginalTable()->getYMax()
        ];
    }
}