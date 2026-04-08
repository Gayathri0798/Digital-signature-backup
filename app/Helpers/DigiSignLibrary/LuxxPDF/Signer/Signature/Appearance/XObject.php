<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: XObject.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing a signature appearance based on an existing XObject
 *
 * An XObject could be an {@link LuxxPDF_Core_Image::toXObject() image}, an extracted
 * {@link LuxxPDF_Core_Document_Page::toXObject() page} or a fresh unique instance of a
 * {@link LuxxPDF_Core_XObject_Form Form XObject}.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Signature_Appearance_XObject
    extends LuxxPDF_Signer_Signature_Appearance_AbstractAppearance
{
    /**
     * The XObject that should be placed into the appearance
     *
     * @var LuxxPDF_Core_XObject
     */
    protected $_xObject;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_XObject $xObject
     */
    public function __construct(LuxxPDF_Core_XObject $xObject)
    {
        $this->_xObject = $xObject;
    }

    /**
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        $this->_xObject = null;
    }

    /**
     * Get the n2-layer XObject.
     *
     * @param LuxxPDF_Signer_SignatureField $field
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Signer $signer
     *
     * @return LuxxPDF_Core_XObject_Form
     */
    protected function _getN2XObject(
        LuxxPDF_Signer_SignatureField $field,
        LuxxPDF_Core_Document $document,
        LuxxPDF_Signer $signer
    )
    {
        $rect = [0, 0, $field->getWidth(), $field->getHeight()];
        $xObject = LuxxPDF_Core_XObject_Form::create($document, $rect);

        $maxWidth = $this->_xObject->getWidth($field->getHeight());
        $maxHeight = $this->_xObject->getHeight($field->getWidth());

        $x = $y = 0;
        if ($maxHeight > $field->getHeight()) {
            $x = $field->getWidth() / 2 - $maxWidth / 2;
            $this->_xObject->draw($xObject->getCanvas(), $x, $y, null, $field->getHeight());
        } else {
            $y = $field->getHeight() / 2 - $maxHeight / 2;
            $this->_xObject->draw($xObject->getCanvas(), $x, $y, $field->getWidth(), null);
        }

        return $xObject;
    }
}