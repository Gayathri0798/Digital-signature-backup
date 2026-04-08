<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: Color.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Abstract class for color structures
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
class LuxxPDF_Core_DataStructure_Color
{
    /**
     * The array of color components
     *
     * @var LuxxPDF_Core_Type_Array
     */
    protected $_components;

    /**
     * Writes the colors components to a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param array $components
     * @param boolean|null $stroking
     */
    static public function writePdfString(LuxxPDF_Core_WriteInterface $writer, $components, $stroking = true)
    {
        foreach ($components AS $value) {
            LuxxPDF_Core_Type_Numeric::writePdfString($writer, $value);
        }

        if ($stroking !== null) {
            $writer->write($stroking ? ' SC' : ' sc');
        }
    }

    /**
     * Writes a color definition directly to a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param array|int|float|string $components
     * @param bool $stroking
     * @throws InvalidArgumentException
     */
    static public function writePdfStringByComponents(LuxxPDF_Core_WriteInterface $writer, $components, $stroking = true)
    {
        if (!is_array($components)) {
            if (is_numeric($components)) {
                $components = [$components];
            } elseif (is_string($components) && strlen($components) > 0 && $components[0] === '#') {
                $components = self::hexToRgb($components);
            } else {
                throw new InvalidArgumentException('Invalid components parameter');
            }
        }

        switch (count($components)) {
            case 1:
                LuxxPDF_Core_DataStructure_Color_Gray::writePdfString($writer, $components, $stroking);
                return;
            case 3:
                LuxxPDF_Core_DataStructure_Color_Rgb::writePdfString($writer, $components, $stroking);
                return;
            case 4:
                LuxxPDF_Core_DataStructure_Color_Cmyk::writePdfString($writer, $components, $stroking);
                return;
        }

        throw new InvalidArgumentException('Invalid components count (' . count($components) . ')');
    }

    /**
     * Create an instance by a PDF array object, PHP array or a hexadecimal string of an RGB value.
     *
     * @param int|float|string|array|LuxxPDF_Core_Type_Array $components
     *          The count of $components define the color space (1 - gray, 3 - RGB, 4 - CMYK). The color values must be between 0 and 1.<br/>
     *          It is also possible to pass a hexadecimal string of an RGB value. The string need to be prefixed by a sharp (#).<br/>
     * @return LuxxPDF_Core_DataStructure_Color
     * @throws InvalidArgumentException
     */
    static public function createByComponents($components)
    {
        if (!$components instanceof LuxxPDF_Core_Type_Array) {
            if (is_string($components) && strlen($components) > 0 && $components[0] === '#') {
                $components = self::hexToRgb($components);
            }

            if (is_scalar($components)) {
                $components = func_get_args();
            }

            if (!is_array($components)) {
                throw new InvalidArgumentException(
                    '$components parameter has to be an array or an instance of LuxxPDF_Core_Type_Array.'
                );
            }

            $_components = new LuxxPDF_Core_Type_Array();
            foreach ($components AS $component) {
                if ($component instanceof LuxxPDF_Core_Type_Numeric) {
                    $_components->push($component);
                } else {
                    $_components->push(new LuxxPDF_Core_Type_Numeric($component));
                }
            }

            $components = $_components;
        }

        switch (count($components)) {
            case 1:
                return new LuxxPDF_Core_DataStructure_Color_Gray($components);
            case 3:
                return new LuxxPDF_Core_DataStructure_Color_Rgb($components);
            case 4:
                return new LuxxPDF_Core_DataStructure_Color_Cmyk($components);
        }

        throw new InvalidArgumentException(
            'Invalid components count (' . count($components) . ')'
        );
    }

    /**
     * Converts a hex encoded string into a component array of red, green and blue values.
     *
     * @param string $hex
     * @return array
     */
    static public function hexToRgb($hex)
    {
        $int = hexdec(ltrim($hex, '#'));

        return [(0xFF & ($int >> 0x10)) / 255, (0xFF & ($int >> 0x8)) / 255, (0xFF & $int) / 255];
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_Array|array|float $components
     */
    public function __construct($components)
    {
        if (!$components instanceof LuxxPDF_Core_Type_Array) {
            $_components = new LuxxPDF_Core_Type_Array();
            // is gray-color
            if (is_scalar($components)) {
                $_components->push(new LuxxPDF_Core_Type_Numeric($components));
            } elseif (is_array($components)) {
                foreach ($components AS $component) {
                    if ($component instanceof LuxxPDF_Core_Type_Numeric) {
                        $_components->push($component);
                    } else {
                        $_components->push(new LuxxPDF_Core_Type_Numeric($component));
                    }
                }
            }

            $components = $_components;
        }

        $this->_components = $components;
    }

    /**
     * Implementation of __clone().
     */
    public function __clone()
    {
        $this->_components = clone $this->_components;
    }

    /**
     * Adjust all color components by a specific value.
     *
     * @param int|float $by
     */
    public function adjustAllComponents($by)
    {
        foreach ($this->_components AS $component) {
            if (!$component instanceof LuxxPDF_Core_Type_Numeric) {
                continue;
            }

            $oValue = $component->getValue();
            $component->setValue(max(0, $oValue + ((float)$by)));
        }
    }

    /**
     * Get the components of the color.
     *
     * @return LuxxPDF_Core_Type_Array
     */
    public function getValue()
    {
        return $this->_components;
    }

    /**
     * Get the data as a PHP value.
     *
     * @return array
     */
    public function toPhp()
    {
        return $this->_components->toPhp();
    }

    /**
     * Write the color as a PDF string to a writer.
     *
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param boolean $stroking
     */
    public function draw(LuxxPDF_Core_WriteInterface $writer, $stroking = true)
    {
        self::writePdfString($writer, $this->toPhp(), $stroking);
    }
}