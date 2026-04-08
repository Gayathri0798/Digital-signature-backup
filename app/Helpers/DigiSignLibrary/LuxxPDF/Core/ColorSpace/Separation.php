<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: Separation.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Separation Color Space
 *
 * 
 * 
 * 
 * @subpackage ColorSpace
 * 
 */
class LuxxPDF_Core_ColorSpace_Separation
    extends LuxxPDF_Core_ColorSpace
    implements LuxxPDF_Core_Resource
{
    /**
     * Creates a spot color color space.
     *
     * @param LuxxPDF_Core_Document $document
     * @param string $name
     * @param int|float|array $c If is array $m, $y, $k will be ignored. The array need 4 entries.
     * @param int|float $m
     * @param int|float $y
     * @param int|float $k
     * @return LuxxPDF_Core_ColorSpace_Separation
     */
    static public function createSpotColor(LuxxPDF_Core_Document $document, $name, $c, $m = null, $y = null, $k = null)
    {
        if (is_array($c)) {
            list($c, $m, $y, $k) = $c;
        }

        $function = $document->createNewObject(new LuxxPDF_Core_Type_Dictionary([
            'FunctionType' => new LuxxPDF_Core_Type_Numeric(2),
            'Domain' => new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(1)
            ]),
            'N' => new LuxxPDF_Core_Type_Numeric(1),
            'Range' => new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(1),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(1),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(1),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(1),
            ]),
            'C0' => new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0),
            ]),
            'C1' => new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Numeric($c),
                new LuxxPDF_Core_Type_Numeric($m),
                new LuxxPDF_Core_Type_Numeric($y),
                new LuxxPDF_Core_Type_Numeric($k),
            ])
        ]));

        $object = $document->createNewObject(new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Name('Separation', true),
            new LuxxPDF_Core_Type_Name($name),
            new LuxxPDF_Core_Type_Name('DeviceCMYK ', true),
            $function
        ]));

        return new self($object);
    }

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
            throw  new InvalidArgumentException('Separation color space needs to be defined by an array of 4 values.');
        }

        if ($this->getFamily() !== 'Separation') {
            throw new InvalidArgumentException('Separation color space has to be named "Separation".');
        }

        if ($this->getPdfValue()->count() !== 4) {
            throw new InvalidArgumentException('Separation color spaces definition has to be defined by 4 values.');
        }
    }

    /**
     * Get the name of the colorant that this Separation color space is intended to represent.
     *
     * @return string
     */
    public function getName()
    {
        return $this->getPdfValue()->offsetGet(1)->getValue();
    }

    /**
     * Set the name of the colorant that this Separation color space is intended to represent.
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->getPdfValue()->offsetGet(1)->setValue($name);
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
     * Get the alternate color space.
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
        if (null === $this->_indirectObject) {
            if (null === $document) {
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
}