<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: PolyLine.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a poly line annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.13
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_PolyLine
    extends LuxxPDF_Core_Document_Page_Annotation_Polygon
{
    /**
     * Creates a poly line annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        $dictionary = parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_POLY_LINE);
        $dictionary->offsetSet('Vertices', new LuxxPDF_Core_Type_Array());

        return $dictionary;
    }

    /** @noinspection PhpMissingParentConstructorInspection */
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'PolyLine')) {
            throw new InvalidArgumentException('The Subtype entry in an poly line annotation shall be "PolyLine".');
        }

        LuxxPDF_Core_Document_Page_Annotation_Markup::__construct($objectOrDictionary);
    }

    /**
     * Set the line ending styles.
     *
     * @see LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle
     * @param string $first
     * @param string $last
     */
    public function setLineEndingStyles($first, $last)
    {
        $le = $this->_annotationDictionary->getValue('LE');
        if (null === $le) {
            $le = new LuxxPDF_Core_Type_Array();
            $this->_annotationDictionary->offsetSet('LE', $le);
        }

        /**
         * @var LuxxPDF_Core_Type_Array $le
         */
        $le = $le->ensure(true);
        $le->clear();
        $le[] = new LuxxPDF_Core_Type_Name($first);
        $le[] = new LuxxPDF_Core_Type_Name($last);
    }

    /**
     * Get the line ending styles.
     *
     * @return array
     */
    public function getLineEndingStyles()
    {
        $le = $this->_annotationDictionary->getValue('LE');
        if (null === $le) {
            return [
                LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle::NONE,
                LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle::NONE
            ];
        }

        return $le->ensure()->toPhp();
    }
}
