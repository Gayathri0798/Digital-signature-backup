<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: ControlValueProgram.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "prep" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/prep.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_ControlValueProgram getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_ControlValueProgram extends  LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The constructor.
     *
     * This table will be copied without changes.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_ControlValueProgram $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_ControlValueProgram $table)
    {
        parent::__construct($table);
    }
}