<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Table.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A generic representation of a table contained in the subsetter.
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
abstract class LuxxPDF_Core_Font_TrueType_Subset_Table
{
    /**
     * The original table.
     *
     * @var LuxxPDF_Core_Font_TrueType_Table
     */
    protected $_originalTable;

    /**
     * The modified data.
     *
     * @var array
     */
    protected $_changedData = [];

    /**
     * Get a class name by tag name.
     *
     * @param $tag
     * @throws InvalidArgumentException
     * @return string
     */
    public static function getClassName($tag)
    {
        $prefix = 'LuxxPDF_Core_Font_TrueType_Subset_Table_';
        switch ($tag) {
            case LuxxPDF_Core_Font_TrueType_Table_Tags::CMAP:
                return $prefix . 'CharacterToGlyphIndexMapping';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::HEADER:
                return $prefix . 'Header';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::HORIZONTAL_HEADER:
                return $prefix . 'HorizontalHeader';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::HORIZONTAL_METRICS:
                return $prefix . 'HorizontalMetrics';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::MAXIMUM_PROFILE:
                return $prefix . 'MaximumProfile';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::CVT:
                return $prefix . 'ControlValue';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::FPGM:
                return $prefix . 'FontProgram';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::GLYF:
                return $prefix . 'GlyphData';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::LOCA:
                return $prefix . 'IndexToLocation';
            case LuxxPDF_Core_Font_TrueType_Table_Tags::PREP:
                return $prefix . 'ControlValueProgram';
        }

        throw new InvalidArgumentException(sprintf('Subsetting for the table "%s" is not implemented.', $tag));
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_Table $originalTable
     */
    public function __construct(LuxxPDF_Core_Font_TrueType_Table $originalTable)
    {
        $this->_originalTable = $originalTable;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        $this->_originalTable->cleanUp();
        $this->_originalTable = null;
        $this->_changedData = null;
    }

    /**
     * Gets the original table.
     *
     * @return LuxxPDF_Core_Font_TrueType_Table
     */
    public function getOriginalTable()
    {
        return $this->_originalTable;
    }

    /**
     * Writes the table.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    public function write(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $record = $this->getOriginalTable()->getRecord();
        $data = $record->getFile()->getReader()->readBytes(
            $record->getLength(),
            $record->getOffset()
        );

        foreach ($this->_changedData as $name => $value) {
            list($offset, $type) = $this->getOriginalTable()->getEntry($name);
            switch ($type) {
                case LuxxPDF_Core_BitConverter::BYTE:
                case LuxxPDF_Core_BitConverter::SHORT:
                case LuxxPDF_Core_BitConverter::USHORT:
                case LuxxPDF_Core_BitConverter::LONG:
                case LuxxPDF_Core_BitConverter::ULONG:
                case LuxxPDF_Core_BitConverter::FIXED:
                    $method = 'formatTo' . $type;
                    $value = LuxxPDF_Core_BitConverter::$method($value);
            }

            $data = substr_replace($data, $value, $offset, strlen($value));
        }

        $writer->write($data);
    }
}