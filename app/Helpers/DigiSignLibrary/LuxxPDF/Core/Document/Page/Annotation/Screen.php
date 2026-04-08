<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Screen.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a screen annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.18 Screen Annotations
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Screen
    extends LuxxPDF_Core_Document_Page_Annotation
{
    /**
     * Creates a screen annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect)
    {
        return LuxxPDF_Core_Document_Page_Annotation::_createAnnotationDictionary(
            $rect,
            LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_SCREEN
        );
    }

    /**
     * The constructor.
     *
     * A screen annotation instance can be created by an existing dictionary, indirect object/reference or by passing
     * the same parameter as for {@link createAnnotationDictionary()}.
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'Screen')) {
            throw new InvalidArgumentException('The Subtype entry in a screen annotation shall be "Screen".');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Get the title of the screen annotation.
     *
     * @param string $encoding
     * @return string|null
     */
    public function getTitle($encoding = 'UTF-8')
    {
        if (!$this->_annotationDictionary->offsetExists('T')) {
            return null;
        }

        return LuxxPDF_Core_Encoding::convertPdfString(
            $this->_annotationDictionary->getValue('T')->getValue(),
            $encoding
        );
    }

    /**
     * Set the title of the screen annotation.
     *
     * @param string|null $title
     * @param string $encoding
     */
    public function setTitle($title, $encoding = 'UTF-8')
    {
        if ($title === null) {
            $this->_annotationDictionary->offsetUnset('T');
            return;
        }

        $title = LuxxPDF_Core_Encoding::toPdfString($title, $encoding);

        if (!$this->_annotationDictionary->offsetExists('T')) {
            $this->_annotationDictionary->offsetSet('T', new LuxxPDF_Core_Type_String($title));
            return;
        }

        $this->_annotationDictionary->getValue('T')->setValue($title);
    }

    /**
     * Get the action of the annotation.
     *
     * If no action is defined false will be returned.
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

        if (!($action instanceof LuxxPDF_Core_Type_Dictionary) || !$action->offsetExists('S')) {
            throw new InvalidArgumentException('Invalid $action parameter. LuxxPDF_Core_Document_Action or LuxxPDF_Core_Type_Dictionary with an S key needed.');
        }

        $this->_annotationDictionary->offsetSet('A', $action);
    }

    /**
     * Get the appearance characteristics object.
     *
     * @param bool $create
     * @return null|LuxxPDF_Core_Document_Page_Annotation_AppearanceCharacteristics
     */
    public function getAppearanceCharacteristics($create = false)
    {
        $mk = $this->_annotationDictionary->getValue('MK');
        if ($mk === null) {
            if ($create == false) {
                return null;
            }

            $mk = new LuxxPDF_Core_Type_Dictionary();
            $this->_annotationDictionary->offsetSet('MK', $mk);
        }

        return new LuxxPDF_Core_Document_Page_Annotation_AppearanceCharacteristics($mk);
    }
}
