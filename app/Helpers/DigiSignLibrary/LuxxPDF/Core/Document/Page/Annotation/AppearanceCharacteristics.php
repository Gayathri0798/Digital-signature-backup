<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: AppearanceCharacteristics.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing annotations appearance characteristics
 *
 * See PDF 32000-1:2008 - 12.5.6.19 Widget Annotations
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_AppearanceCharacteristics
{
    /**
     * The dictionary
     *
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_dictionary;

    /**
     * @var LuxxPDF_Core_Type_IndirectObjectInterface
     */
    protected $_indirectReference;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_AbstractType $objectOrDictionary
     */
    public function __construct(LuxxPDF_Core_Type_AbstractType $objectOrDictionary)
    {
        if ($objectOrDictionary instanceof LuxxPDF_Core_Type_IndirectObjectInterface) {
            $this->_indirectReference = $objectOrDictionary;
        }

        $this->_dictionary = $objectOrDictionary->ensure();
    }

    /**
     * Get the dictionary of it.
     *
     * @return LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary()
    {
        return $this->_dictionary;
    }

    /**
     * Get the rotation value.
     *
     * @return int|float
     */
    public function getRotation()
    {
        if (!$this->_dictionary->offsetExists('R')) {
            return 0;
        }

        return $this->_dictionary->getValue('R')->getValue();
    }

    /**
     * Set the rotation value.
     *
     * @param null|int|float $rotation
     * @return self
     */
    public function setRotation($rotation)
    {
        if (null === $rotation) {
            $this->_dictionary->offsetUnset('R');
            return null;
        }

        $this->_dictionary->offsetSet('R', new LuxxPDF_Core_Type_Numeric($rotation));

        return $this;
    }

    /**
     * Get the border color.
     *
     * @return null|LuxxPDF_Core_DataStructure_Color
     */
    public function getBorderColor()
    {
        $bc = $this->_dictionary->getValue('BC');
        if (null === $bc || count($bc) === 0) {
            return null;
        }

        return LuxxPDF_Core_DataStructure_Color::createByComponents($bc);
    }

    /**
     * Set the border color.
     *
     * @param null|array|int|float|LuxxPDF_Core_DataStructure_Color $borderColor
     * @return self
     */
    public function setBorderColor($borderColor)
    {
        if (null === $borderColor) {
            $this->_dictionary->offsetUnset('BC');
            return null;
        }

        if (!$borderColor instanceof LuxxPDF_Core_DataStructure_Color) {
            $borderColor = LuxxPDF_Core_DataStructure_Color::createByComponents($borderColor);
        }

        $this->_dictionary->offsetSet('BC', $borderColor->getValue());

        return $this;
    }

    /**
     * Get the background color.
     *
     * @return null|LuxxPDF_Core_DataStructure_Color
     */
    public function getBackgroundColor()
    {
        $bg = $this->_dictionary->getValue('BG');
        if (null === $bg || count($bg) === 0) {
            return null;
        }

        return LuxxPDF_Core_DataStructure_Color::createByComponents($bg);
    }

    /**
     * Set the background color.
     *
     * @param null|array|int|float|LuxxPDF_Core_DataStructure_Color $backgroundColor
     * @return self
     */
    public function setBackgroundColor($backgroundColor)
    {
        if (null === $backgroundColor) {
            $this->_dictionary->offsetUnset('BG');
            return null;
        }

        if (!$backgroundColor instanceof LuxxPDF_Core_DataStructure_Color) {
            $backgroundColor = LuxxPDF_Core_DataStructure_Color::createByComponents($backgroundColor);
        }

        $this->_dictionary->offsetSet('BG', $backgroundColor->getValue());

        return $this;
    }
}