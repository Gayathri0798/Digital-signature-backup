<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: DeviceRgb.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * DeviceRGB Color Space
 *
 * 
 * 
 * 
 * @subpackage ColorSpace
 * 
 */
class LuxxPDF_Core_ColorSpace_DeviceRgb
    extends LuxxPDF_Core_ColorSpace
{
    /**
     * Creates an instance of this color space.
     *
     * @return LuxxPDF_Core_ColorSpace_DeviceRgb
     */
    static public function create()
    {
        return new self(new LuxxPDF_Core_Type_Name('DeviceRGB'));
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_AbstractType $name
     * @throws InvalidArgumentException
     */
    public function __construct(LuxxPDF_Core_Type_AbstractType $name)
    {
        parent::__construct($name);

        if ($this->getFamily() !== 'DeviceRGB') {
            throw new InvalidArgumentException('DeviceRgb color space has to be named "DeviceRGB".');
        }
    }

    /**
     * Get the color components of this color space.
     *
     * @return integer
     */
    public function getColorComponents()
    {
        return 3;
    }

    /**
     * Get the default decode array of this color space.
     *
     * @return array
     */
    public function getDefaultDecodeArray()
    {
        return [0., 1., 0., 1., 0., 1.];
    }
}