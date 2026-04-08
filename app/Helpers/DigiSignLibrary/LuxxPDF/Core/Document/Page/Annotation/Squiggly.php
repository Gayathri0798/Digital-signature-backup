<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Squiggly.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a squiggly-underline annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.10
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Squiggly
extends LuxxPDF_Core_Document_Page_Annotation_TextMarkup
{
    /**
     * Creates a underline annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        return parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation::TYPE_SQUIGGLY);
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', LuxxPDF_Core_Document_Page_Annotation::TYPE_SQUIGGLY)) {
            throw new InvalidArgumentException('The Subtype entry in a squiggly-underline annotation shall be "Squiggly".');
        }

        parent::__construct($objectOrDictionary);
    }
}