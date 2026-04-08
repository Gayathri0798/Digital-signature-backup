<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: HorizontalHeader.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "hhea" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/hhea.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_HorizontalHeader getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_HorizontalHeader extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_HorizontalHeader $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_HorizontalHeader $table)
    {
        parent::__construct($table);
    }

    /**
     * Set the maximum advance width value in 'hmtx' table.
     *
     * @param int $value
     */
    public function setAdvanceWidthMax($value)
    {
        $this->_changedData['advanceWidthMax'] = $value;
    }

    /**
     * Set the minimum left sidebearing value in 'hmtx' table.
     *
     * @param int $value
     */
    public function setMinLeftSideBearing($value)
    {
        $this->_changedData['minLeftSideBearing'] = $value;
    }

    /**
     * Sets the minimum right sidebearing value.
     *
     * Calculated as Min(aw - lsb - (xMax - xMin)).
     *
     * @param int $value
     */
    public function setMinRightSideBearing($value)
    {
        $this->_changedData['minRightSideBearing'] = $value;
    }

    /**
     * Sets the xMax extend value.
     *
     * Calculated as Max(lsb + (xMax - xMin))
     *
     * @param int $xMaxExtent
     */
    public function setXMaxExtent($xMaxExtent)
    {
        $this->_changedData['xMaxExtent'] = $xMaxExtent;
    }

    /**
     * Sets the number of hMetric entries in 'hmtx' table.
     *
     * @param int $value
     */
    public function setNumberOfHMetrics($value)
    {
        $this->_changedData['numberOfHMetrics'] = $value;
    }
}