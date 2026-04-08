<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Form.php 1470 2020-05-13 08:30:18Z  $
 */

/**
 * Class representing a Form XObject
 *
 * 
 * 
 * 
 * 
 */
class LuxxPDF_Core_XObject_Form extends LuxxPDF_Core_XObject implements
    LuxxPDF_Core_Canvas_ContainerInterface
{
    /**
     * The BBox rectangle
     */
    protected $_bbox;
    
    /**
     * The canvas object for this form XObject
     *  
     * @var LuxxPDF_Core_Canvas
     */
    protected $_canvas;
    
    /**
     * Create an Form XObject.
     * 
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $bbox
     * @return LuxxPDF_Core_XObject_Form
     */
    static public function create(
		LuxxPDF_Core_Document $document,
        $bbox
    )
    {
    	if (!$bbox instanceof LuxxPDF_Core_DataStructure_Rectangle) {
    	    $bbox = LuxxPDF_Core_DataStructure_Rectangle::byArray($bbox);
    	}
    	
    	$dict = new LuxxPDF_Core_Type_Dictionary();
    	$dict->offsetSet('BBox', $bbox->getValue());
    	$dict->offsetSet('Filter', new LuxxPDF_Core_Type_Name('FlateDecode', true));
    	
    	$stream = new LuxxPDF_Core_Type_Stream($dict);
    	$object = $document->createNewObject($stream);
    	
    	$xObject = new self($object);
        $xObject->ensureDefaultKeys();
    	$xObject->_bbox = $bbox;
    	
    	return $xObject;
    }

    /**
     * Ensures the default keys.
     */
    public function ensureDefaultKeys()
    {
        $dict = $this->getObject()->ensure(true)->getValue();
        $dict->offsetSet('Type', new LuxxPDF_Core_Type_Name('XObject', true));
        $dict->offsetSet('Subtype', new LuxxPDF_Core_Type_Name('Form', true));
        $dict->offsetSet('FormType', new LuxxPDF_Core_Type_Numeric(1));
    }

    /**
     * Get the canvas for this form XObject.
     * 
     * @return LuxxPDF_Core_Canvas
     */
    public function getCanvas()
    {
        if (null === $this->_canvas) {
            $this->_canvas = new LuxxPDF_Core_Canvas($this);
        }
        
        return $this->_canvas;
    }
    
    /**
     * Get the indirect object of this XObject.
     *
     * @param bool $observe
     * @return LuxxPDF_Core_Type_IndirectObject
     */
    public function getObject($observe = false)
    {
        if ($observe) {
            $this->_indirectObject->observe();
        }

        return $this->_indirectObject;
    }
    
    /**
     * Get the stream proxy.
     * 
     * @return LuxxPDF_Core_Canvas_StreamProxyInterface
     */
    public function getStreamProxy()
    {
        /** @var LuxxPDF_Core_Type_Stream $stream */
        $stream = $this->_indirectObject->ensure(true);
        return $stream;
    }

    /**
     * Get the BBox value or rectangle.
     *
     * @param boolean $asRect
     * @return LuxxPDF_Core_DataStructure_Rectangle|LuxxPDF_Core_Type_Array
     * @throws LuxxPDF_Core_Type_Exception
     * @throws LuxxPDF_Core_Type_IndirectReference_Exception
     */
    public function getBBox($asRect = true)
    {
        if (null === $this->_bbox) {
            $dict = $this->getObject()->ensure()->getValue();

            $bbox = $dict->getValue('BBox');
            if ($bbox instanceof LuxxPDF_Core_Type_IndirectReference) {
                $bbox = $bbox->ensure();
            }

            if (!$bbox instanceof LuxxPDF_Core_Type_Array) {
                throw new LuxxPDF_Core_Type_Exception('Required /BBox value is missing or not an array.');
            }

            if ($asRect === false) {
                return $bbox;
            }
            
            $this->_bbox = new LuxxPDF_Core_DataStructure_Rectangle($bbox);
        }
        
        if ($asRect !== false) {
            return $this->_bbox;
        }
        
        return $this->_bbox->getValue();
    }

    /**
     * Get the bounding box after applying the transformation matrix.
     *
     * @return LuxxPDF_Core_Geometry_Rectangle
     */
    protected function _getBBox()
    {
        $rect = $this->getBBox();
        $m = $this->getMatrix();
        if ($m instanceof LuxxPDF_Core_Geometry_Matrix) {
            $gs = new LuxxPDF_Core_Canvas_GraphicState($m);

            $ll = $gs->toUserSpace(LuxxPDF_Core_Geometry_Vector::byPoint($rect->getRectangle()->getLl()));
            $ur = $gs->toUserSpace(LuxxPDF_Core_Geometry_Vector::byPoint($rect->getRectangle()->getUr()));

            $rect = new LuxxPDF_Core_Geometry_Rectangle(
                min($ll->getX(), $ur->getX()),
                min($ll->getY(), $ur->getY()),
                max($ll->getX(), $ur->getX()),
                max($ll->getY(), $ur->getY())
            );
        }

        return $rect;
    }

    /**
     * Get the height of the XObject.
     * 
     * @see LuxxPDF_Core_Canvas_ContainerInterface::getHeight()
     * @param float $width To get the height in relation to a width value keeping the aspect ratio
     * @return float
     */
    public function getHeight($width = null)
    {
        $rect = $this->_getBBox();
         
        $height = $rect->getHeight();
        if (null === $width) {
            return $height;
        }
        
        return $width * $height / $this->getWidth();
    }
    
    /**
     * Get the width of the XObject.
     * 
     * @see LuxxPDF_Core_Canvas_ContainerInterface::getWidth()
     * @param float $height To get the width in relation to a height value keeping the aspect ratio
     * @return float
     */
    public function getWidth($height = null)
    {
        $rect = $this->_getBBox();
        $width = $rect->getWidth();
        if (null === $height) {
            return $width;
        }

        return $height * $width / $this->getHeight();
    }

    /**
     * Get the form matrix.
     *
     * @param boolean $asArray Defines whether the matrix be returned as an array or as a matrix instance.
     * @return boolean|LuxxPDF_Core_Geometry_Matrix|array
     */
    public function getMatrix($asArray = false)
    {
        /**
         * @var $dict LuxxPDF_Core_Type_Dictionary
         */
        $dict = $this->_indirectObject->ensure(true)->getValue();
        if (!$dict->offsetExists('Matrix')) {
            return false;
        }

        $matrix = $dict->offsetGet('Matrix')->ensure();

        if ($asArray) {
            return $matrix->toPhp();
        }

        return new LuxxPDF_Core_Geometry_Matrix($matrix->toPhp());
    }

    /**
     * Set the form matrix.
     *
     * @param int[]|LuxxPDF_Core_Geometry_Matrix $matrix An array of six numbers or a matrix instance.
     */
    public function setMatrix($matrix)
    {
        /**
         * @var $dict LuxxPDF_Core_Type_Dictionary
         */
        $dict = $this->_indirectObject->ensure(true)->getValue();

        if (!$matrix) {
            $dict->offsetUnset('Matrix');
            return;
        }

        if (!($matrix instanceof LuxxPDF_Core_Geometry_Matrix)) {
            $matrix = new LuxxPDF_Core_Geometry_Matrix($matrix);
        }

        $dict['Matrix'] = new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Numeric($matrix->getA()),
            new LuxxPDF_Core_Type_Numeric($matrix->getB()),
            new LuxxPDF_Core_Type_Numeric($matrix->getC()),
            new LuxxPDF_Core_Type_Numeric($matrix->getD()),
            new LuxxPDF_Core_Type_Numeric($matrix->getE()),
            new LuxxPDF_Core_Type_Numeric($matrix->getF()),
        ]);
    }

    /**
     * Get a group attributes object.
     * 
     * @return null|LuxxPDF_Core_TransparencyGroup
     */
    public function getGroup()
    {
        /**
         * @var $dict LuxxPDF_Core_Type_Dictionary
         */
        $dict = $this->_indirectObject->ensure(true)->getValue();
        if (!$dict->offsetExists('Group')) {
            return null;
        }
        
        return new LuxxPDF_Core_TransparencyGroup($dict->getValue('Group')->ensure());
    }
    
    /**
     * Set the group attributes object.
     * 
     * @param false|LuxxPDF_Core_TransparencyGroup $group
     * @throws InvalidArgumentException
     */
    public function setGroup($group)
    {
        $dict = $this->_indirectObject->ensure(true)->getValue();
        if (false === $group) {
            $dict->offsetUnset('Group');
            return;
        }
        
        if (!$group instanceof LuxxPDF_Core_TransparencyGroup) {
            throw new InvalidArgumentException('Group parameter has to be an instance of LuxxPDF_Core_TransparencyGroup');
        }
        
        $dict['Group'] = $group->getDictionary();
    }
    
    /**
     * Draw the external object on the canvas.
     *
     * @param LuxxPDF_Core_Canvas $canvas
     * @param float $x
     * @param float $y
     * @param float $width
     * @param float $height
     * @return mixed|void
     */
    public function draw(LuxxPDF_Core_Canvas $canvas, $x = 0., $y = 0., $width = null, $height = null)
    {
        $origWidth = $this->getWidth();
        $origHeight = $this->getHeight();
        
    	$canvas->saveGraphicState();
    	if ($width === null) {
            $width = $this->getWidth($height);
        }
    	if ($height === null) {
            $height = $this->getHeight($width);
        }
    
    	$canvas->addCurrentTransformationMatrix($width / $origWidth, 0, 0, $height / $origHeight, $x, $y);
    	$canvas->drawXObject($this);
    	$canvas->restoreGraphicState();
    }
}