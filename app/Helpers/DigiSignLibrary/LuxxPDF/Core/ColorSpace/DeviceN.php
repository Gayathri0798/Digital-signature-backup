<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: DeviceN.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * DeviceN Color Space
 *
 * 
 * 
 * 
 * @subpackage ColorSpace
 * 
 */
class LuxxPDF_Core_ColorSpace_DeviceN
    extends LuxxPDF_Core_ColorSpace
    implements LuxxPDF_Core_Resource
{
    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_AbstractType $definition
     * @throws InvalidArgumentException
     */
    public function __construct(LuxxPDF_Core_Type_AbstractType $definition)
    {
        parent::__construct($definition);

        if (!$this->_value instanceof LuxxPDF_Core_Type_Array) {
            throw  new InvalidArgumentException('DeviceN color space needs to be defined by an array of at least 4 values.');
        }

        if ($this->getFamily() !== 'DeviceN') {
            throw new InvalidArgumentException('DeviceN color space has to be named "DeviceN".');
        }

        if ($this->getPdfValue()->count() < 4) {
            throw new InvalidArgumentException('DeviceN color spaces definition has to be defined by at least 4 values.');
        }
    }

    /**
     * Get the names specifying the individual color components.
     *
     * @return array
     */
    public function getNames()
    {
        return $this->getPdfValue()->offsetGet(1)->getValue()->toPhp();
    }

    /**
     * Set the names specifying the individual color components.
     *
     * @param LuxxPDF_Core_Type_Name|array $names
     */
    public function setNames($names)
    {
        $value = $this->getPdfValue()->offsetGet(1);

        if ($names instanceof LuxxPDF_Core_Type_Name) {
            $value->setValue($names);
        } else {
            if (!is_array($names)) {
                $names = [$names];
            }

            foreach ($names AS $name) {
                if (!$name instanceof LuxxPDF_Core_Type_Name) {
                   $name = new LuxxPDF_Core_Type_Name($name);
                }

                $value->push($name);
            }
        }
    }

    /**
     * Get the alternate color space.
     *
     * @return LuxxPDF_Core_ColorSpace|LuxxPDF_Core_ColorSpace_DeviceCmyk|LuxxPDF_Core_ColorSpace_DeviceGray|LuxxPDF_Core_ColorSpace_DeviceRgb|LuxxPDF_Core_ColorSpace_IccBased|LuxxPDF_Core_ColorSpace_Separation
     */
    public function getAlternateColorSpace()
    {
        $alternate = $this->getPdfValue()->offsetGet(2)->getValue();

        return LuxxPDF_Core_ColorSpace::createByDefinition($alternate);
    }

    /**
     * Alias for getAlternateColorSpace()
     *
     * @return LuxxPDF_Core_ColorSpace|LuxxPDF_Core_ColorSpace_DeviceCmyk|LuxxPDF_Core_ColorSpace_DeviceGray|LuxxPDF_Core_ColorSpace_DeviceRgb|LuxxPDF_Core_ColorSpace_IccBased|LuxxPDF_Core_ColorSpace_Separation
     * @deprecated
     */
    public function getAlternateSpace()
    {
        return $this->getAlternateColorSpace();
    }

    /**
     * Set the alternate color space.
     *
     * @param LuxxPDF_Core_ColorSpace $colorSpace
     */
    public function setAlternateColorSpace(LuxxPDF_Core_ColorSpace $colorSpace)
    {
        $value = $this->getPdfValue();
        if ($colorSpace instanceof LuxxPDF_Core_Resource) {
            $value->offsetSet(2, $colorSpace->getIndirectObject());
            return;
        }

        $value->offsetSet(2, $colorSpace->getPdfValue());
    }

    /**
     * Set the tint transformation function.
     *
     * @param LuxxPDF_Core_Type_AbstractType $tintTransform
     * @throws InvalidArgumentException
     */
    public function setTintTransform(LuxxPDF_Core_Type_AbstractType $tintTransform)
    {
        $dict = $tintTransform->ensure();
        if ($dict instanceof LuxxPDF_Core_Type_Stream) {
            $dict = $dict->getValue();
        }

        if (!$dict->offsetExists('FunctionType')) {
            throw new InvalidArgumentException('$tintTransformation shall be a PDF function.');
        }

        $this->getPdfValue()->offsetSet(3, $tintTransform);
    }

    /**
     * Get the tint transformation function.
     *
     * @return LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_Stream
     */
    public function getTintTransform()
    {
        return $this->getPdfValue()->offsetGet(3)->ensure();
    }

    /**
     * Gets an indirect object for this color space dictionary.
     *
     * @see LuxxPDF_Core_Resource::getIndirectObject()
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     * @throws InvalidArgumentException
     */
    public function getIndirectObject(LuxxPDF_Core_Document $document = null)
    {
        if ($this->_indirectObject === null) {
            if ($document === null) {
                throw new InvalidArgumentException('To initialize a new object $document parameter is not optional!');
            }

            $this->_indirectObject = $document->createNewObject($this->getPdfValue());
        }

        return $this->_indirectObject;
    }

    /**
     * Get the resource type of an implementation.
     *
     * @return string
     */
    public function getResourceType()
    {
        return LuxxPDF_Core_Resource::TYPE_COLOR_SPACE;
    }

    /**
     * Get the default decode array of this color space.
     *
     * @return array
     */
    public function getDefaultDecodeArray()
    {
        $result = [];
        for ($i = 0; $i < $this->getColorComponents(); $i++) {
            $result[] = 0.;
            $result[] = 1.;
        }

        return $result;
    }
}