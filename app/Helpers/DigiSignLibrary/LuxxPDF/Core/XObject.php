<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: XObject.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Abstract class representing an external object
 *
 * 
 * 
 * 
 * 
 */
abstract class LuxxPDF_Core_XObject implements LuxxPDF_Core_Resource
{
    /**
     * The indirect object of the XObject
     *
     * @var LuxxPDF_Core_Type_IndirectObject
     */
    protected $_indirectObject;

    /**
     * Release XObject instances by a document instance.
     *
     * @param LuxxPDF_Core_Document $document
     */
    static public function freeCache(LuxxPDF_Core_Document $document)
    {
        $document->clearCache(LuxxPDF_Core_Document::CACHE_X_OBJECT);
    }

    /**
     * Get an external object by an indirect object/reference.
     *
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $xObjectReference
     * @param string $subType
     * @return LuxxPDF_Core_XObject_Form|LuxxPDF_Core_XObject_Image
     * @throws LuxxPDF_Exception_NotImplemented
     */
    static public function get(LuxxPDF_Core_Type_IndirectObjectInterface $xObjectReference, $subType = null)
    {
        $indirectObject = $xObjectReference;

        $document = $indirectObject->getOwnerPdfDocument();
        $ident = $indirectObject->getObjectIdent();
        if ($document->hasCache(LuxxPDF_Core_Document::CACHE_X_OBJECT, $ident)) {
            return $document->getCache(LuxxPDF_Core_Document::CACHE_X_OBJECT, $ident);
        }

        if ($indirectObject instanceof LuxxPDF_Core_Type_IndirectReference) {
            $indirectObject = $indirectObject->getValue();
        }

        $xObjectDict = $indirectObject->ensure(true)->getValue();
        $subType = $subType ?: $xObjectDict->getValue('Subtype')->getValue();
        
        switch ($subType) {
            case 'Image':
                $xObject = new LuxxPDF_Core_XObject_Image($indirectObject);
                break;
            case 'Form':
                $xObject = new LuxxPDF_Core_XObject_Form($indirectObject);
                break;
            default:
                throw new LuxxPDF_Exception_NotImplemented('Not implemented yet. (XObject: ' . $subType . ')');
        }

        $document->addCache(LuxxPDF_Core_Document::CACHE_X_OBJECT, $ident, $xObject);

        return $xObject;
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $indirectObject
     */
    public function __construct(LuxxPDF_Core_Type_IndirectObjectInterface $indirectObject)
    {
        if ($indirectObject instanceof LuxxPDF_Core_Type_IndirectReference) {
            $indirectObject = $indirectObject->getValue();
        }

        $this->_indirectObject = $indirectObject;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        $document = $this->_indirectObject->getOwnerPdfDocument();
        $ident = $this->_indirectObject->getObjectIdent();
        $this->_indirectObject = null;
        $document->clearCache(LuxxPDF_Core_Document::CACHE_X_OBJECT, $ident);
    }

    /**
     * Get the indirect object of this XObject.
     *
     * @param LuxxPDF_Core_Document|null $document
     * @return LuxxPDF_Core_Type_IndirectObject
     */
    public function getIndirectObject(LuxxPDF_Core_Document $document = null)
    {
        return $this->_indirectObject;
    }

    /**
     * Get the resource type for external objects.
     * 
     * @see LuxxPDF_Core_Resource::getResourceType()
     * @return string
     */
    public function getResourceType()
    {
        return LuxxPDF_Core_Resource::TYPE_X_OBJECT;
    }
    
    /**
     * Draw the external object on the canvas.
     *
     * @param LuxxPDF_Core_Canvas $canvas
     * @param int $x
     * @param int $y
     * @param null|float $width
     * @param null|float $height
     * @return mixed
     */
    abstract public function draw(LuxxPDF_Core_Canvas $canvas, $x = 0, $y = 0, $width = null, $height = null);

    /* it is not possible to implement an abstract method which also is defined in an interface by the implementing class...
    abstract function getHeight();
    
    abstract function getWidth();
    */
}