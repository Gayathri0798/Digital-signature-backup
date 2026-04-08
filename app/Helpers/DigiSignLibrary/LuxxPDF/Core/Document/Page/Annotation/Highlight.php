<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Highlight.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a highlight annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.10
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Highlight
extends LuxxPDF_Core_Document_Page_Annotation_TextMarkup
{
    /**
     * Creates a highlight annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        return parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation::TYPE_HIGHLIGHT);
    }

    /**
     * The constructor.
     *
     * @param array|LuxxPDF_Core_DataStructure_Rectangle|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $objectOrDictionary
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', LuxxPDF_Core_Document_Page_Annotation::TYPE_HIGHLIGHT)) {
            throw new InvalidArgumentException('The Subtype entry in a highlight annotation shall be "Highlight".');
        }

        parent::__construct($objectOrDictionary);
    }
}