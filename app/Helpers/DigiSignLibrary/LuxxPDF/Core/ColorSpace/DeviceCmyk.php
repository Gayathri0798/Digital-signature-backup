<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: DeviceCmyk.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * DeviceCMYK Color Space
 *
 * 
 * 
 * 
 * @subpackage ColorSpace
 * 
 */
class LuxxPDF_Core_ColorSpace_DeviceCmyk
    extends LuxxPDF_Core_ColorSpace
{
    /**
     * Creates an instance of this color space.
     *
     * @return LuxxPDF_Core_ColorSpace_DeviceCmyk
     */
    static public function create()
    {
        return new self(new LuxxPDF_Core_Type_Name('DeviceCMYK'));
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

        if ($this->getFamily() !== 'DeviceCMYK') {
            throw new InvalidArgumentException('DeviceCmyk color space has to be named "DeviceCMYK.');
        }
    }

    /**
     * Get the color components of this color space.
     *
     * @return integer
     */
    public function getColorComponents()
    {
        return 4;
    }

    /**
     * Get the default decode array of this color space.
     *
     * @return array
     */
    public function getDefaultDecodeArray()
    {
        return [0., 1., 0., 1., 0., 1., 0., 1.];
    }
}