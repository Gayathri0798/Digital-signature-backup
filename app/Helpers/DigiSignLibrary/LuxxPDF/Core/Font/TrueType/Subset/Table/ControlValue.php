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
 * This class represents the "cvt " table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/cvt.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_ControlValue getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_ControlValue extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The constructor.
     *
     * This table will be copied without changes.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_ControlValue $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_ControlValue $table)
    {
        parent::__construct($table);
    }
}