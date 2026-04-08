<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: Special.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Special Color
 *
 * Special colors are used in Pattern, Separation, DeviceN and ICCBased colour spaces.
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
class LuxxPDF_Core_DataStructure_Color_Special
    extends LuxxPDF_Core_DataStructure_Color
    implements LuxxPDF_Core_DataStructure_DataStructureInterface
{
    /**
     * Writes a color definition directly to a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param array|float $components
     * @param boolean $stroking Stroking flag
     * @throws InvalidArgumentException
     */
    static public function writePdfString(LuxxPDF_Core_WriteInterface $writer, $components, $stroking = true)
    {
        if (!is_array($components)) {
            $components = [$components];
        }

        foreach ($components AS $value) {
            if (is_numeric($value)) {
                LuxxPDF_Core_Type_Numeric::writePdfString($writer, $value);
            } else {
                LuxxPDF_Core_Type_Name::writePdfString($writer, $value);
            }
        }

        $writer->write($stroking ? ' SCN' : ' scn');
    }

    /** @noinspection PhpMissingParentConstructorInspection */
    /**
     * The constructor.
     *
     * @param float|LuxxPDF_Core_Type_Array $components
     * @throws InvalidArgumentException
     */
    public function __construct($components)
    {
        if (!$components instanceof LuxxPDF_Core_Type_Array) {
            $_components = new LuxxPDF_Core_Type_Array();

            if (is_scalar($components)) {
                $components = func_get_args();
            }

            foreach ($components AS $component) {
                if ($component instanceof LuxxPDF_Core_Type_Numeric || $component instanceof LuxxPDF_Core_Type_Name) {
                    $_components->push($component);
                } else if (is_numeric($component)) {
                    $_components->push(new LuxxPDF_Core_Type_Numeric($component));
                } else {
                    $_components->push(new LuxxPDF_Core_Type_Name($component));
                }
            }

            $components = $_components;
        }

        $this->_components = $components;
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