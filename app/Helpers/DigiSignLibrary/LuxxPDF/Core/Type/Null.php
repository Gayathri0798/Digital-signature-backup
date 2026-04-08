<?php
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Null.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * Class representing a null object
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Null extends LuxxPDF_Core_Type_AbstractType
    implements LuxxPDF_Core_Type_ScalarValue
{
    /**
     * @var LuxxPDF_Core_Type_Null
     */
    static protected $_instance;

    /**
     * Get a singleton instance of this class.
     *
     * @return LuxxPDF_Core_Type_Null
     */
    static public function getInstance()
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }

    /**
     * Parses a php null value to a pdf null string and writes it into a writer.
     *
     * @see LuxxPDF_Core_Type_AbstractType
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param null $value
     * @return void
     */
    static public function writePdfString(LuxxPDF_Core_WriteInterface $writer, $value)
    {
        $writer->write(' null');
    }

    /**
     * Implementation of __clone().
     */
    public function __clone()
    {
        unset($this->_observed);
    }

    /**
     * Add an observer to the object (will never be called by a NULL object).
     *
     * Implementation of the Observer Pattern.
     *
     * @param SplObserver $observer
     */
    public function attach(SplObserver $observer)
    {
        // this type of object will never change a value
    }

    /**
     * Implementation of the abstract setValue() method which is useless for this object type.
     * 
     * @see LuxxPDF_Core_Type_AbstractType::setValue()
     * @param null $value
     * @throws LuxxPDF_Core_Type_Exception
     */
    public function setValue($value)
    {
        throw new LuxxPDF_Core_Type_Exception('PDF Type of NULL cannot have a value.');
    }
    
    /**
     * Get the null value.
     *
     * @see LuxxPDF_Core_Type_AbstractType::getValue()
     * @return null
     */
    public function getValue()
    {
        return null;
    }
    
    /**
     * Returns the type as a formatted PDF string.
     *
     * @param LuxxPDF_Core_Document|null $pdfDocument
     * @return string
     */
    public function toPdfString(LuxxPDF_Core_Document $pdfDocument = null)
    {
        return ' null';
    }

    /**
     * Writes the type as a formatted PDF string to the document.
     *
     * @param LuxxPDF_Core_Document $pdfDocument
     */
    public function writeTo(LuxxPDF_Core_Document $pdfDocument)
    {
        $pdfDocument->write(' null');
    }

    /**
     * Converts the PDF data type to a PHP data type and returns it.
     *
     * @return null
     */
    public function toPhp()
    {
        return null;
    }    
}