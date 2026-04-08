<?php
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage Geometry
 * 
 * @version    $Id: Point.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing a point
 * 
 * 
 * 
 * 
 * @subpackage Geometry
 * 
 */
class LuxxPDF_Core_Geometry_Point implements LuxxPDF_Core_Geometry_Collidable
{
    /**
     * The x coordinate value
     * 
     * @var float
     */
    protected $_x = 0.0;
    
    /**
     * The y coordinate value
     * 
     * @var float
     */
    protected $_y = 0.0;
    
    /**
     * The constructor.
     * 
     * @param float $x The x coordinate
     * @param float $y The y coordinate
     */
    public function __construct($x, $y)
    {
        $this->_x = (float)$x;
        $this->_y = (float)$y;
    }
    
    /**
     * Get the x coordinate value.
     * 
     * @return float
     */
    public function getX()
    {
        return $this->_x;
    }
    
    /**
     * Set the x coordinate value.
     *
     * @param float $x The new x coordinate
     */
    public function setX($x)
    {
        $this->_x = (float)$x;
    }
    
    /**
     * Get the y coordinate value.
     *
     * @return float
     */
    public function getY()
    {
        return $this->_y;
    }
    
    /**
     * Set the y coordinate value.
     *
     * @param float $y The new y coordinate
     */
    public function setY($y)
    {
    	$this->_y = (float)$y;
    }

    /**
     * Compares a point against this one.
     * 
     * @param LuxxPDF_Core_Geometry_Point $point Compare point
     * @return boolean
     */
    public function isEqual(LuxxPDF_Core_Geometry_Point $point)
    {
    	return (
    	    (abs($this->_x - $point->getX()) < LuxxPDF_Core::FLOAT_COMPARISON_PRECISION) &&
			(abs($this->_y - $point->getY()) < LuxxPDF_Core::FLOAT_COMPARISON_PRECISION)
    	);
    }

    /**
     * @inheritdoc
     */
    public function collides(LuxxPDF_Core_Geometry_Collidable $geometry)
    {
        if ($geometry instanceof LuxxPDF_Core_Geometry_Rectangle) {
            return $geometry->contains($this);
        } elseif ($geometry instanceof self) {
            return $geometry->isEqual($this);
        }

        throw new InvalidArgumentException(get_class($this) . ' cannot collide with ' . get_class($geometry));
    }
}