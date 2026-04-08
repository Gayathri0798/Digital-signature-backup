<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: Rectangle.php 1444 2020-03-17 20:17:45Z  $
 */

/**
 * Data structure class for rect objects
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @property float $llx
 * @property float $lly
 * @property float $urx
 * @property float $ury
 */
class LuxxPDF_Core_DataStructure_Rectangle
    implements LuxxPDF_Core_DataStructure_DataStructureInterface
{
    /**
     * An array representing a rectangle [llx lly urx ury]
     *
     * @var LuxxPDF_Core_Type_Array
     */
    protected $_array;

    /**
     * Create a rectangle by a specific argument.
     *
     * @param array|LuxxPDF_Core_Geometry_Rectangle|LuxxPDF_Core_DataStructure_Rectangle $rectangle
     * @return LuxxPDF_Core_DataStructure_Rectangle
     * @throws InvalidArgumentException
     */
    static public function create($rectangle)
    {
        if (is_array($rectangle)) {
            return self::byArray($rectangle);
        } elseif ($rectangle instanceof LuxxPDF_Core_Geometry_Rectangle || $rectangle instanceof self) {
            return self::byRectangle($rectangle);
        }

        throw new InvalidArgumentException('Parameter needs to be of a Rectangle type or an array.');
    }

    /**
     * Create a rect object or array from a php array.
     *
     * @param array $phpArray
     * @param boolean $getValue
     * @throws InvalidArgumentException
     * @return LuxxPDF_Core_Type_Array|LuxxPDF_Core_DataStructure_Rectangle
     */
    static public function byArray(array $phpArray, $getValue = false)
    {
        $phpArray = array_values($phpArray);
        if (count($phpArray) !== 4) {
            throw new InvalidArgumentException('A rect should have at least 4 points.');
        }

        $array = new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Numeric($phpArray[0]),
            new LuxxPDF_Core_Type_Numeric($phpArray[1]),
            new LuxxPDF_Core_Type_Numeric($phpArray[2]),
            new LuxxPDF_Core_Type_Numeric($phpArray[3])
        ]);

        if ($getValue === false) {
            return new self($array);
        } else {
            return $array;
        }
    }

    /**
     * Create an instance by another rectangle instance.
     *
     * @param LuxxPDF_Core_Geometry_Rectangle|LuxxPDF_Core_DataStructure_Rectangle $rectangle
     * @return LuxxPDF_Core_DataStructure_Rectangle
     */
    static public function byRectangle($rectangle)
    {
        if ($rectangle instanceof LuxxPDF_Core_Geometry_Rectangle) {
            $ll = $rectangle->getLl();
            $ur = $rectangle->getUr();

            return self::byArray([
                $ll->getX(), $ll->getY(), $ur->getX(), $ur->getY()
            ]);
        }

        if ($rectangle instanceof self) {
            return self::byArray($rectangle->toPhp());
        }

        throw new InvalidArgumentException('Parameter needs to be of a Rectangle type.');
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_Array $array
     * @throws InvalidArgumentException
     */
    public function __construct(LuxxPDF_Core_Type_Array $array = null)
    {
        if (null === $array) {
            $array = new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0),
                new LuxxPDF_Core_Type_Numeric(0)
            ]);
        }

        if ($array->count() !== 4) {
            throw new InvalidArgumentException(
                sprintf(
                    'A rectangle should be an array of 4 numeric values. %s given.',
                    $array->count()
                )
            );
        }

        $this->_array = $array;
    }

    /**
     * Implementation of clone.
     */
    public function __clone()
    {
        $this->_array = clone $this->_array;
    }

    /**
     * Get handler.
     *
     * @param string $name
     * @return float|integer
     * @throws InvalidArgumentException
     */
    public function __get($name)
    {
        $array = $this->_array;

        switch ($name) {
            case 'llx':
                return min(
                    $array->offsetGet(0)->ensure()->getValue(),
                    $array->offsetGet(2)->ensure()->getValue()
                );

            case 'lly':
                return min(
                    $array->offsetGet(1)->ensure()->getValue(),
                    $array->offsetGet(3)->ensure()->getValue()
                );

            case 'urx':
                return max(
                    $array->offsetGet(0)->ensure()->getValue(),
                    $array->offsetGet(2)->ensure()->getValue()
                );

            case 'ury':
                return max(
                    $array->offsetGet(1)->ensure()->getValue(),
                    $array->offsetGet(3)->ensure()->getValue()
                );
        }

        throw new InvalidArgumentException(
            'Undefined property: LuxxPDF_Core_DataStructure_Rectangle::' . $name
        );
    }

    /**
     * Set handler.
     *
     * @param string $name
     * @param float|integer $value
     * @throws InvalidArgumentException
     */
    public function __set($name, $value)
    {
        $array = $this->_array;

        switch ($name) {
            case 'llx':
                $index = $array->offsetGet(0)->ensure()->getValue() > $array->offsetGet(2)->ensure()->getValue()
                    ? 2
                    : 0;
                break;

            case 'lly':
                $index = $array->offsetGet(1)->ensure()->getValue() > $array->offsetGet(3)->ensure()->getValue()
                    ? 3
                    : 1;
                break;

            case 'urx':
                $index = $array->offsetGet(0)->ensure()->getValue() > $array->offsetGet(2)->ensure()->getValue()
                    ? 0
                    : 2;
                break;

            case 'ury':
                $index = $array->offsetGet(1)->ensure()->getValue() > $array->offsetGet(3)->ensure()->getValue()
                    ? 1
                    : 3;
                break;

            default:
                throw new InvalidArgumentException(
                    'Undefined property: LuxxPDF_Core_DataStructure_Rectangle::' . $name
                );
        }

        $array->offsetGet($index)->setValue($value);
    }

    /**
     * Set the lower left x-coordinate.
     *
     * @param integer|float $llx
     */
    public function setLlx($llx)
    {
        $this->llx = $llx;
    }

    /**
     * Get the lower left x-coordinate.
     *
     * @return integer|float
     */
    public function getLlx()
    {
        return $this->llx;
    }

    /**
     * Set the lower left y-coordinate.
     *
     * @param integer|float $lly
     */
    public function setLly($lly)
    {
        $this->lly = $lly;
    }

    /**
     * Get the lower left y-coordinate.
     *
     * @return integer|float
     */
    public function getLly()
    {
        return $this->lly;
    }

    /**
     * Set the upper right x-coordinate.
     *
     * @param integer|float $urx
     */
    public function setUrx($urx)
    {
        $this->urx = $urx;
    }

    /**
     * Get the upper right x-coordinate.
     *
     * @return integer|float
     */
    public function getUrx()
    {
        return $this->urx;
    }

    /**
     * Set the upper right y-coordinate.
     *
     * @param integer|float $ury
     */
    public function setUry($ury)
    {
        $this->ury = $ury;
    }

    /**
     * Get the upper right y-coordinate.
     *
     * @return integer|float
     */
    public function getUry()
    {
        return $this->ury;
    }

    /**
     * Set all coordinates.
     *
     * @param float|integer $llx Lower left x value
     * @param float|integer $lly Lower left y value
     * @param float|integer $urx Upper right x value
     * @param float|integer $ury Upper right y value
     */
    public function setAll($llx, $lly, $urx, $ury)
    {
        foreach (func_get_args() AS $key => $value) {
            $this->_array->offsetGet($key)->ensure()->setValue($value);
        }
    }

    /**
     * Get the width of the rect.
     *
     * @return integer|float
     */
    public function getWidth()
    {
        $llx = $this->_array->offsetGet(0)->ensure()->getValue();
        $urx = $this->_array->offsetGet(2)->ensure()->getValue();

        return abs($urx - $llx);
    }

    /**
     * Get the height of the rect.
     *
     * @return integer|float
     */
    public function getHeight()
    {
        $lly = $this->_array->offsetGet(1)->ensure()->getValue();
        $ury = $this->_array->offsetGet(3)->ensure()->getValue();

        return abs($ury - $lly);
    }

    /**
     * Get the PDF value object.
     *
     * @return LuxxPDF_Core_Type_Array
     * @see LuxxPDF_Core_DataStructure_DataStructureInterface::getValue()
     */
    public function getValue()
    {
        return $this->_array;
    }

    /**
     * Get the data as a PHP value.
     *
     * @return array
     */
    public function toPhp()
    {
        return [
            $this->_array[0]->ensure()->getValue(),
            $this->_array[1]->ensure()->getValue(),
            $this->_array[2]->ensure()->getValue(),
            $this->_array[3]->ensure()->getValue()
        ];
    }

    /**
     * Return this rectangle as a {@link LuxxPDF_Core_Geometry_Rectangle} instance.
     *
     * @return LuxxPDF_Core_Geometry_Rectangle
     */
    public function getRectangle()
    {
        return new LuxxPDF_Core_Geometry_Rectangle(
            $this->_array[0]->ensure()->getValue(),
            $this->_array[1]->ensure()->getValue(),
            $this->_array[2]->ensure()->getValue(),
            $this->_array[3]->ensure()->getValue()
        );
    }

    /**
     * Checks whether this rectangle contains another rectangle.
     *
     * @param LuxxPDF_Core_Geometry_Rectangle|LuxxPDF_Core_DataStructure_Rectangle $otherRect
     * @return boolean
     * @throws InvalidArgumentException
     */
    public function contains($otherRect)
    {
        if ($otherRect instanceof self) {
            $otherRect = $otherRect->getRectangle();
        }

        if (!($otherRect instanceof LuxxPDF_Core_Geometry_Rectangle)) {
            throw new InvalidArgumentException('$otherRect need to be instance of LuxxPDF_Core_Geometry_Rectangle or LuxxPDF_Core_DataStructure_Rectangle');
        }

        $thisRect = $this->getRectangle();
        return $thisRect->contains($otherRect);
    }

    /**
     * Checks whether this rectangle intersects another rectangle.
     *
     * @param LuxxPDF_Core_Geometry_Rectangle|LuxxPDF_Core_DataStructure_Rectangle $otherRect
     * @return boolean
     * @throws InvalidArgumentException
     */
    public function intersect($otherRect)
    {
        if ($otherRect instanceof self) {
            $otherRect = $otherRect->getRectangle();
        }

        if (!($otherRect instanceof LuxxPDF_Core_Geometry_Rectangle)) {
            throw new InvalidArgumentException('$otherRect need to be instance of LuxxPDF_Core_Geometry_Rectangle or LuxxPDF_Core_DataStructure_Rectangle');
        }

        $thisRect = $this->getRectangle();
        return $thisRect->intersect($otherRect);
    }
}