<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: Gray.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Gray Color
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
class LuxxPDF_Core_DataStructure_Color_Gray
    extends LuxxPDF_Core_DataStructure_Color
    implements LuxxPDF_Core_DataStructure_DataStructureInterface
{
    /**
     * Writes a color definition directly to a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param array|float $components An array of 1 component or the value for the gray color
     * @param boolean $stroking Stroking flag
     * @throws InvalidArgumentException
     */
    static public function writePdfString(LuxxPDF_Core_WriteInterface $writer, $components, $stroking = true)
    {
        if (!is_array($components)) {
            $components = [$components];
        }

        if (count($components) !== 1) {
            throw new InvalidArgumentException(
                'Invalid $components parameter for a gray color.'
            );
        }

        parent::writePdfString($writer, $components, null);
        $writer->write($stroking ? ' G' : ' g');
    }

    /**
     * The constructor.
     *
     * @param float|LuxxPDF_Core_Type_Array $components
     * @throws InvalidArgumentException
     */
    public function __construct($components)
    {
        parent::__construct($components);

        if ($this->_components->count() !== 1) {
            throw new InvalidArgumentException(
                'Invalid $components parameter for a gray color.'
            );
        }
    }

    /**
     * Draw the color on a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param boolean $stroking
     * @see writePdfString()
     */
    public function draw(LuxxPDF_Core_WriteInterface $writer, $stroking = true)
    {
        self::writePdfString($writer, $this->toPhp(), $stroking);
    }
}