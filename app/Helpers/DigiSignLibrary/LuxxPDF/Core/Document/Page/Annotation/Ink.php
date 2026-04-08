<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Ink.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing an ink annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.13
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Ink
    extends LuxxPDF_Core_Document_Page_Annotation_Markup
{
    /**
     * @var LuxxPDF_Core_Document_Page_Annotation_BorderStyle
     */
    protected $_borderStyle;

    /**
     * Creates an ink annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        $dictionary = parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_INK);
        $dictionary->offsetSet('InkList', new LuxxPDF_Core_Type_Array());

        return $dictionary;
    }

    /**
     * The constructor.
     *
     * @param array|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $objectOrDictionary
     * @throws InvalidArgumentException
     */
    public function __construct($objectOrDictionary)
    {
        $dictionary = $objectOrDictionary instanceof LuxxPDF_Core_Type_AbstractType
            ? $objectOrDictionary->ensure(true)
            : $objectOrDictionary;

        if (!($dictionary instanceof LuxxPDF_Core_Type_Dictionary)) {
            $args = func_get_args();
            $objectOrDictionary = $dictionary = call_user_func_array(
                ['self', 'createAnnotationDictionary'],
                $args
            );
            unset($args);
        }

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'Ink')) {
            throw new InvalidArgumentException('The Subtype entry in an ink annotation shall be "Ink".');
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
     * Add an ink list.
     *
     * @param float[] $inkList
     */
    public function addInkList(array $inkList)
    {
        $_inkList = new LuxxPDF_Core_Type_Array();

        foreach ($inkList AS $value) {
            $_inkList->offsetSet(null, new LuxxPDF_Core_Type_Numeric($value));
        }

        $inkLists = $this->_annotationDictionary->getValue('InkList')->ensure(true);
        $inkLists[] = $_inkList;
    }

    /**
     * Get an ink list at a specific index.
     *
     * @param $index
     * @return null|float[]
     */
    public function getInkList($index)
    {
        /**
         * @var LuxxPDF_Core_Type_Array $inkLists
         */
        $inkLists = $this->_annotationDictionary->getValue('InkList')->ensure();

        $inkList = $inkLists->offsetGet($index);

        return $inkList === null
            ? null
            : $inkList->ensure()->toPhp();
    }

    /**
     * Set ink lists.
     *
     * @param array[] $inkLists
     */
    public function setInkLists(array $inkLists)
    {
        /**
         * @var LuxxPDF_Core_Type_Array $_inkLists
         */
        $_inkLists = $this->_annotationDictionary->getValue('InkList')->ensure(true);
        $_inkLists->clear();

        foreach ($inkLists as $inkList) {
            if (!is_array($inkList)) {
                throw new InvalidArgumentException('Parameter needs to be an array of float/numeric arrays.');
            }

            $this->addInkList($inkList);
        }
    }

    /**
     * Get all ink lists.
     *
     * @return array[]
     */
    public function getInkLists()
    {
        if (!$this->_annotationDictionary->offsetExists('InkList')) {
            return [];
        }

        return $this->_annotationDictionary->getValue('InkList')->ensure()->toPhp();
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
