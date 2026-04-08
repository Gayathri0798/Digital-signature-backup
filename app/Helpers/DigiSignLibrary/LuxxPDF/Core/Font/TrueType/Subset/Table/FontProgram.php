<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: FontProgram.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "fpgm" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/fpgm.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_FontProgram getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_FontProgram extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The constructor.
     *
     * This table will be copied without changes.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_FontProgram $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_FontProgram $table)
    {
        parent::__construct($table);
    }
}