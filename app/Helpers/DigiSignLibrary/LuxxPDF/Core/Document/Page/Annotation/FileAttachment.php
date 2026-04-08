<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: FileAttachment.php 1443 2020-03-17 15:30:36Z  $
 */

/**
 * Class representing a file attachment annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.15
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_FileAttachment
    extends LuxxPDF_Core_Document_Page_Annotation_Markup
{
    /**
     * Icon name defined in PDF 32000-1:2008 - 12.5.6.15 File attachment annotations
     *
     * @var string
     */
    const ICON_GRAPH = 'Graph';

    /**
     * Icon name defined in PDF 32000-1:2008 - 12.5.6.15 File attachment annotations
     *
     * @var string
     */
    const ICON_PUSH_PIN = 'PushPin';

    /**
     * Icon name defined in PDF 32000-1:2008 - 12.5.6.15 File attachment annotations
     *
     * @var string
     */
    const ICON_PAPERCLIP = 'Paperclip';

    /**
     * Icon name defined in PDF 32000-1:2008 - 12.5.6.15 File attachment annotations
     *
     * @var string
     */
    const ICON_TAG = 'Tag';

    /**
     * Ensures a valid file specification parameter.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dict
     * @param LuxxPDF_Core_FileSpecification|LuxxPDF_Core_Type_IndirectObject|LuxxPDF_Core_Type_Dictionary $fileSpecification
     */
    static private function _setFileSpecification(LuxxPDF_Core_Type_Dictionary $dict, $fileSpecification)
    {
        if ($fileSpecification instanceof LuxxPDF_Core_FileSpecification) {
            $fileSpecification = $fileSpecification->getDictionary();
        } elseif ($fileSpecification instanceof LuxxPDF_Core_Type_IndirectObject) {
            $fileSpecification = new LuxxPDF_Core_Type_IndirectReference($fileSpecification);
        }

        if (!$fileSpecification instanceof LuxxPDF_Core_Type_AbstractType) {
            throw new InvalidArgumentException('File specification parameter cannot be resolved as a dictionary.');
        }

        $fileSpecificationDict = $fileSpecification->ensure();
        if (!$fileSpecificationDict instanceof LuxxPDF_Core_Type_Dictionary) {
            throw new InvalidArgumentException('File specification parameter cannot be resolved as a dictionary.');
        }

        if (!$fileSpecificationDict->offsetExists('F')) {
            throw new InvalidArgumentException('File specification dictionary needs to have a F entry.');
        }

        $dict->offsetSet('FS', $fileSpecification);
    }

    /**
     * Creates an annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @param LuxxPDF_Core_FileSpecification|LuxxPDF_Core_Type_IndirectObject|LuxxPDF_Core_Type_Dictionary $fileSpecification
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect, $fileSpecification)
    {
        $dict = parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_FILE_ATTACHMENT);
        self::_setFileSpecification($dict, $fileSpecification);

        return $dict;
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

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'FileAttachment')) {
            throw new InvalidArgumentException('The Subtype entry in a file attachment annotation shall be "FileAttachment".');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Set the file specification.
     *
     * @param LuxxPDF_Core_FileSpecification|LuxxPDF_Core_Type_IndirectObject|LuxxPDF_Core_Type_Dictionary $fileSpecification
     */
    public function setFileSpecification($fileSpecification)
    {
        self::_setFileSpecification($this->getDictionary(), $fileSpecification);
    }

    /**
     * Get the file specification.
     *
     * @return LuxxPDF_Core_FileSpecification
     */
    public function getFileSpecification()
    {
        return new LuxxPDF_Core_FileSpecification($this->getDictionary()->getValue('FS'));
    }

    /**
     * Get the icon name of the annotation.
     *
     * @return string
     */
    public function getIconName()
    {
        if (!$this->_annotationDictionary->offsetExists('Name')) {
            return self::ICON_PUSH_PIN;
        }

        return $this->_annotationDictionary->getValue('Name')->getValue();
    }

    /**
     * Set the name of the icon that shall be used in displaying the annotation.
     *
     * @param null|string $iconName
     */
    public function setIconName($iconName)
    {
        if (null == $iconName) {
            $this->_annotationDictionary->offsetUnset('Name');
            return;
        }

        if (!$this->_annotationDictionary->offsetExists('Name')) {
            $this->_annotationDictionary->offsetSet('Name', new LuxxPDF_Core_Type_Name($iconName));
            return;
        }

        $this->_annotationDictionary->getValue('Name')->setValue($iconName);
    }
}