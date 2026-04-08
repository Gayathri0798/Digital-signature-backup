<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Popup.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a Pop-up annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.14
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Popup
    extends LuxxPDF_Core_Document_Page_Annotation
{
    /**
     * Creates an annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        return parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_POPUP);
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'Popup')) {
            throw new InvalidArgumentException('The Subtype entry in a Pop-up annotation shall be "Popup".');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Checks if the popup is open.
     *
     * @return boolean
     */
    public function isOpen()
    {
        if (!$this->_annotationDictionary->offsetExists('Open')) {
            return false;
        }

        return $this->_annotationDictionary->getValue('Open')->getValue();
    }

    /**
     * Set the open flag of the popup.
     *
     * @param boolean $open
     */
    public function setOpen($open)
    {
        if (false == $open) {
            $this->_annotationDictionary->offsetUnset('Open');
            return;
        }

        if (!$this->_annotationDictionary->offsetExists('Open')) {
            $this->_annotationDictionary->offsetSet('Open', new LuxxPDF_Core_Type_Boolean($open));
            return;
        }

        $this->_annotationDictionary->getValue('Open')->setValue($open);
    }

    /**
     * Get the parent annotation.
     *
     * @return null|LuxxPDF_Core_Document_Page_Annotation
     */
    public function getParent()
    {
        if (!$this->_annotationDictionary->offsetExists('Parent')) {
            return null;
        }

        return LuxxPDF_Core_Document_Page_Annotation::byObjectOrDictionary(
            $this->_annotationDictionary->getValue('Parent')
        );
    }

    /**
     * Set the parent annotation.
     *
     * @param LuxxPDF_Core_Document_Page_Annotation $annotation
     * @throws InvalidArgumentException
     */
    public function setParent(LuxxPDF_Core_Document_Page_Annotation $annotation)
    {
        $object = $annotation->getIndirectObject();
        if (!$object instanceof LuxxPDF_Core_Type_IndirectObjectInterface) {
            throw new InvalidArgumentException(
                'Using an annotation object as a parent of another requires that ' .
                'the parent annotation is attached to an indirect object.'
            );
        }

        $this->_annotationDictionary->offsetSet('Parent', $object);
    }
}