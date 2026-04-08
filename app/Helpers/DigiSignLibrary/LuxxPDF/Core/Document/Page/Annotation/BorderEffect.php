<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: BorderEffect.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing annotations border effect dictionary
 *
 * See PDF 32000-1:2008 - 12.5.4 Border Styles
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_BorderEffect
{
    /**
     * Border effect
     *
     * @var string
     */
    const NONE = 'S';

    /**
     * Border effect
     *
     * @var string
     */
    const CLOUDY = 'C';

    /**
     * The dictionary
     *
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_dictionary;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dictionary
     */
    public function __construct(LuxxPDF_Core_Type_Dictionary $dictionary)
    {
        $this->_dictionary = $dictionary;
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
     * Get the border effect name.
     *
     * @return string
     */
    public function getName()
    {
        if (!$this->_dictionary->offsetExists('S')) {
            return self::NONE;
        }

        return $this->_dictionary->getValue('S')->getValue();
    }

    /**
     * Set the border effect name.
     *
     * @param null|string $name
     * @return self
     */
    public function setName($name)
    {
        if (null === $name) {
            $this->_dictionary->offsetUnset('S');
            return null;
        }

        $this->_dictionary->offsetSet('S', new LuxxPDF_Core_Type_Name($name));

        if ($name == self::NONE) {
            $this->_dictionary->offsetUnset('I');
        }

        return $this;
    }

    /**
     * Get the intensity of the effect.
     *
     * @return int|float
     */
    public function getIntensity()
    {
        if (!$this->_dictionary->offsetExists('I')) {
            return 0;
        }

        return $this->_dictionary->getValue('I')->getValue();
    }

    /**
     * Set the border width.
     *
     * @param null|int|float $intensity
     * @return self
     */
    public function setIntensity($intensity)
    {
        if (null === $intensity) {
            $this->_dictionary->offsetUnset('I');
            return null;
        }

        $this->_dictionary->offsetSet('I', new LuxxPDF_Core_Type_Numeric($intensity));

        return $this;
    }
}