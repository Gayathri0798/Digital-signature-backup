<?php
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Numeric.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * Class representing a numeric object
 * 
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Numeric extends LuxxPDF_Core_Type_AbstractType
    implements LuxxPDF_Core_Type_ScalarValue
{
    /**
     * The numeric value
     * 
     * @var integer|float
     */
    protected $_value = 0;
    
    /**
     * This helper method simulates the overflow behavior of a 32bit system on a 64bit system.
     * 
     * @param integer $value
     * @return integer
     */
    static public function ensure32BitInteger($value)
    {
    	if (PHP_INT_SIZE === 4 || ($value) < (2147483647)) {
            return $value;
        }
        //x need to be a var otherwise a zend_guard 5.2 encrypted package will make this to -1
        $x = 4294967295;
        return ($value | ($x << 32));
    }
    
    /**
     * Parses a php integer or float value to a pdf numeric string and write it into a writer.
     *
     * @see LuxxPDF_Core_Type_AbstractType
     * @param LuxxPDF_Core_WriteInterface $writer
     * @param integer|float $value
     * @return void
     */
    static public function writePdfString(LuxxPDF_Core_WriteInterface $writer, $value)
    {
        if ($value == 0) {
            $writer->write(' 0');
        } elseif (is_int($value)) {
            $writer->write(' ' . $value);
        } else {
            $writer->write(' ' . rtrim(rtrim(sprintf('%.5F', $value), '0'), '.'));
        }
    }

    /** @noinspection PhpMissingParentConstructorInspection */
    /**
     * The constructor.
     * 
     * @param integer|float $value
     */
    public function __construct($value = null)
    {
        unset($this->_observed);
        
        if (null !== $value) {
            $this->_value = $value + 0;
        }
    }
    
    /**
     * Set the numeric value.
     * 
     * @param float|integer $value
     * @see LuxxPDF_Core_Type_AbstractType::setValue()
     */
    public function setValue($value)
    {
        $value += 0;
            
        if ($value === $this->_value) {
            return;
        }
        
        $this->_value = $value;
        
        if (isset($this->_observed)) {
            $this->notify();
        }
    }
    
    /**
     * Ger the numeric value.
     *
     * @return float
     * @see LuxxPDF_Core_Type_AbstractType::getValue()
     */
    public function getValue()
    {
        return $this->_value;
    }
    
    /**
     * Returns the type as a formatted PDF string.
     *
     * @param LuxxPDF_Core_Document|null $pdfDocument
     * @return string
     */
    public function toPdfString(LuxxPDF_Core_Document $pdfDocument = null)
    {
        if ($this->_value == 0) {
            return ' 0';
        }

        if (is_int($this->_value)) {
            return ' ' . $this->_value;
        }

        return ' ' . rtrim(rtrim(sprintf('%.5F', $this->_value), '0'), '.');
    }

    /**
     * Writes the type as a formatted PDF string to the document.
     *
     * @param LuxxPDF_Core_Document $pdfDocument
     */
    public function writeTo(LuxxPDF_Core_Document $pdfDocument)
    {
        $pdfDocument->write($this->toPdfString($pdfDocument));
    }
    
    /**
     * Converts the PDF data type to a PHP data type and returns it.
     *
     * @return float
     */
    public function toPhp()
    {
        return $this->_value;
    }
}