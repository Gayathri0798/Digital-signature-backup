<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: IndexToLocation.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * This class represents the "loca" table in a sub-setting context.
 *
 * See {@link https://www.microsoft.com/typography/otspec/loca.htm} for more details.
 *
 * @method LuxxPDF_Core_Font_TrueType_Table_IndexToLocation getOriginalTable()
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Subset_Table_IndexToLocation extends LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The glyph locations.
     *
     * @var int[]
     */
    private $_locations = [];

    /**
     * The table format.
     *
     * @var int
     */
    private $_format = 0;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table_IndexToLocation $table
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table_IndexToLocation $table)
    {
        parent::__construct($table);
    }

    /**
     * @inheritdoc
     */
    public function cleanUp()
    {
        parent::cleanUp();
        $this->_locations = null;
    }

    /**
     * Set the location format.
     *
     * 0 for short offsets (Offset16), 1 for long (Offset32).
     *
     * @see LuxxPDF_Core_Font_TrueType_Subset_Table_Header::setIndexToLocFormat()
     * @param int $value
     */
    public function setFormat($value)
    {
        $this->_format = $value;
    }

    /**
     * Set the glyph locations.
     *
     * @param int[] $data
     */
    public function setLocations(array $data)
    {
        $this->_locations = $data;
    }

    /**
     * @inheritdoc
     */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        if ($this->_format === 0) {
            foreach ($this->_locations as $value) {
                $writer->write(LuxxPDF_Core_BitConverter::formatToUInt16($value / 2));
            }
        } else {
            foreach ($this->_locations as $value) {
                $writer->write(LuxxPDF_Core_BitConverter::formatToUInt32($value));
            }
        }
    }
}