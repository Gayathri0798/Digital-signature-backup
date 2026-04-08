<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Link.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a Link annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.5
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Link
    extends LuxxPDF_Core_Document_Page_Annotation
{
    /**
     * @var LuxxPDF_Core_Document_Page_Annotation_BorderStyle
     */
    protected $_borderStyle;

    /**
     * Creates an link annotation dictionary.
     *
     * If the $actionOrDestination parameter is a scalar value it will become an
     * {@link LuxxPDF_Core_Document_Action_Uri Uri action}.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @param string|LuxxPDF_Core_Document_Destination|LuxxPDF_Core_Document_Action $actionOrDestination
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect, $actionOrDestination)
    {
        $dictionary = parent::_createAnnotationDictionary($rect, self::TYPE_LINK);

        if (is_scalar($actionOrDestination)) {
            $actionOrDestination = new LuxxPDF_Core_Document_Action_Uri($actionOrDestination);
        }

        if ($actionOrDestination instanceof LuxxPDF_Core_Document_Action) {
            $dictionary->offsetSet('A', $actionOrDestination->getActionDictionary());
        } else if ($actionOrDestination instanceof LuxxPDF_Core_Document_Destination) {
            $dictionary->offsetSet('Dest', $actionOrDestination->getDestinationArray());
        } else {
            throw new InvalidArgumentException(
                '$actionOrDestination argument has to be type of LuxxPDF_Core_Document_Action or LuxxPDF_Core_Document_Destination'
            );
        }

        $dictionary->offsetSet('Border', new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Numeric(0),
            new LuxxPDF_Core_Type_Numeric(0),
            new LuxxPDF_Core_Type_Numeric(0)
        ]));
        
        return $dictionary;
    }
    
    /**
     * The constructor.
     *
     * A link annotation instance can be created by an existing dictionary, indirect object/reference or by passing
     * the same parameter as for {@link createAnnotationDictionary()}.
     *
     * @param bool|int|float|string|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $objectOrDictionary
     * @throws InvalidArgumentException
     */
    public function __construct($objectOrDictionary)
    {
        $dictionary = $objectOrDictionary instanceof LuxxPDF_Core_Type_AbstractType
            ? $objectOrDictionary->ensure(true)
            : $objectOrDictionary;

    	if (!($dictionary instanceof LuxxPDF_Core_Type_Dictionary)) {
            $args = func_get_args();
            $dictionary = $objectOrDictionary = call_user_func_array(
    	        ['self', 'createAnnotationDictionary'],
    	        $args
    	    );
            unset($args);
    	}
    
    	if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'Link')) {
    		throw new InvalidArgumentException('The Subtype entry in a Link annotation shall be "Link".');
    	}
    	 
    	parent::__construct($objectOrDictionary);
    }

    /**
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        parent::cleanUp();

        if (null !== $this->_borderStyle) {
            $this->_borderStyle->cleanUp();
            $this->_borderStyle = null;
        }
    }

    /**
     * Get the destination of the item.
     *
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_Document_Destination|false
     * @throws BadMethodCallException
     */
    public function getDestination(LuxxPDF_Core_Document $document = null)
    {
    	if (!$this->_annotationDictionary->offsetExists('Dest')) {
            return false;
        }
    
    	$dest = $this->_annotationDictionary->getValue('Dest')->ensure();
    	if ($dest instanceof LuxxPDF_Core_Type_StringValue || $dest instanceof LuxxPDF_Core_Type_Name) {
    		if ($document === null) {
    			throw new BadMethodCallException('To resolve a named destination the $document parameter has to be set.');
    		}
    
    		return LuxxPDF_Core_Document_Destination::findByName($document, $dest->getValue());
    	}
    
    	return new LuxxPDF_Core_Document_Destination($dest);
    }
    
    /**
     * Set the destination of the item.
     *
     * @param LuxxPDF_Core_Document_Destination|LuxxPDF_Core_Type_Array|LuxxPDF_Core_Type_String $destination
     * @throws InvalidArgumentException
     */
    public function setDestination($destination)
    {
    	if ($destination instanceof LuxxPDF_Core_Document_Destination) {
            $destination = $destination->getDestinationArray();
        }
    
    	if (!($destination instanceof LuxxPDF_Core_Type_Array) &&
			!($destination instanceof LuxxPDF_Core_Type_StringValue) &&
			!($destination instanceof LuxxPDF_Core_Type_Name))
    	{
    		throw new InvalidArgumentException('Only valid destination values allowed (LuxxPDF_Core_Type_Array, LuxxPDF_Core_Type_StringValue, LuxxPDF_Core_Type_Name or LuxxPDF_Core_Document_Destination)');
    	}
    
    	$this->_annotationDictionary->offsetSet('Dest', $destination);
    	$this->_annotationDictionary->offsetUnset('A');
    }
    
    /**
     * Get the action of the item.
     *
     * @return bool|LuxxPDF_Core_Document_Action
     */
    public function getAction()
    {
    	if (!$this->_annotationDictionary->offsetExists('A')) {
            return false;
        }
    
    	return LuxxPDF_Core_Document_Action::byObjectOrDictionary($this->_annotationDictionary->getValue('A'));
    }

    /**
     * Set the action of the annotation.
     *
     * The action could be an instance of {@link LuxxPDF_Core_Document_Action} or a plain dictionary representing
     * the action.
     *
     * @throws InvalidArgumentException
     * @param LuxxPDF_Core_Document_Action|LuxxPDF_Core_Type_Dictionary $action
     */
    public function setAction($action)
    {
    	if ($action instanceof LuxxPDF_Core_Document_Action) {
            $action = $action->getActionDictionary();
        }
    
    	if (!($action instanceof LuxxPDF_Core_Type_Dictionary) || !$action->offsetExists('S'))
    	{
    		throw new InvalidArgumentException('Invalid $action parameter. LuxxPDF_Core_Document_Action or LuxxPDF_Core_Type_Dictionary with an S key needed.');
    	}
    
    	$this->_annotationDictionary->offsetSet('A', $action);
    	$this->_annotationDictionary->offsetUnset('Dest');
    }

    /**
     * Set the Quadpoints.
     *
     * @param int|float|array $x1OrArray
     * @param int|float $y1
     * @param int|float $x2
     * @param int|float $y2
     * @param int|float $x3
     * @param int|float $y3
     * @param int|float $x4
     * @param int|float $y4
     */
    public function setQuadPoints($x1OrArray, $y1 = null, $x2 = null, $y2 = null, $x3 = null, $y3 = null, $x4 = null, $y4 = null)
    {
        if (is_array($x1OrArray)) {
            if (count($x1OrArray) != 8) {
                throw new InvalidArgumentException('Quadpoints needs to be an array of 8 numeric values!');
            }
            $x1 = $x1OrArray[0];
            $y1 = $x1OrArray[1];
            $x2 = $x1OrArray[2];
            $y2 = $x1OrArray[3];
            $x3 = $x1OrArray[4];
            $y3 = $x1OrArray[5];
            $x4 = $x1OrArray[6];
            $y4 = $x1OrArray[7];
        } else {
            $x1 = $x1OrArray;
        }

        $points = new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Numeric($x1),
            new LuxxPDF_Core_Type_Numeric($y1),
            new LuxxPDF_Core_Type_Numeric($x2),
            new LuxxPDF_Core_Type_Numeric($y2),
            new LuxxPDF_Core_Type_Numeric($x3),
            new LuxxPDF_Core_Type_Numeric($y3),
            new LuxxPDF_Core_Type_Numeric($x4),
            new LuxxPDF_Core_Type_Numeric($y4)
        ]);
        
        $this->_annotationDictionary->offsetSet('QuadPoints', $points);
    }

    /**
     * Get the Quadpoints.
     *
     * @return array
     */
    public function getQuadPoints()
    {
        if ($this->_annotationDictionary->offsetExists('QuadPoints')) {
            return $this->_annotationDictionary->getValue('QuadPoints')->ensure()->toPhp();
        }

        $rect = $this->getRect();

        return [
            $rect->getLlx(), $rect->getLly(), // x1
            $rect->getUrx(), $rect->getLly(), // x2
            $rect->getUrx(), $rect->getUry(), // x3
            $rect->getLlx(), $rect->getUry(), // x4
        ];
    }

    /**
     * Get the border style object.
     *
     * @return null|LuxxPDF_Core_Document_Page_Annotation_BorderStyle
     */
    public function getBorderStyle()
    {
        if (null === $this->_borderStyle) {
            $this->_borderStyle = new LuxxPDF_Core_Document_Page_Annotation_BorderStyle($this);
        }

        return $this->_borderStyle;
    }
}