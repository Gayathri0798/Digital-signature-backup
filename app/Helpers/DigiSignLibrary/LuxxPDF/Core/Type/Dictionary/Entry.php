<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Entry.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * Class representing a pair of a name object and a value in a dictionary
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Dictionary_Entry extends LuxxPDF_Core_Type_AbstractType
    implements SplObserver
{
    /**
     * The key
     *
     * @var LuxxPDF_Core_Type_Name
     */
    protected $_key;

    /**
     * The value
     *
     * @var LuxxPDF_Core_Type_AbstractType
     */
    protected $_value;

    /** @noinspection PhpMissingParentConstructorInspection */
    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_Name $key
     * @param LuxxPDF_Core_Type_AbstractType $value
     */
    public function __construct(LuxxPDF_Core_Type_Name $key = null, LuxxPDF_Core_Type_AbstractType $value = null)
    {
        unset($this->_observed);

        if (null !== $key) {
            $this->_key = $key;
        }

        if (null !== $value) {
            if ($value instanceof LuxxPDF_Core_Type_IndirectObject) {
                $value = new LuxxPDF_Core_Type_IndirectReference($value);
            }

            $this->_value = $value;
        }
    }

    /**
     * Implementation of __clone().
     *
     * @see LuxxPDF_Core_Type_AbstractType::__clone()
     * @internal
     */
    public function __clone()
    {
        $this->_key = clone $this->_key;
        $this->_value = clone $this->_value;

        parent::__clone();
    }

    /**
     * Clone the object recursively in the context of a document.
     *
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_Type_AbstractType
     */
    public function deepClone(LuxxPDF_Core_Document $document)
    {
        $clone = clone $this;
        $clone->_key = $clone->_key->deepClone($document);
        $clone->_value = $clone->_value->deepClone($document);

        return $clone;
    }

    /**
     * Add an observer to the object.
     *
     * Implementation of the observer pattern.
     *
     * This overwritten method forwards the attach()-call to the key and value.
     *
     * @param SplObserver $observer
     */
    public function attach(SplObserver $observer)
    {
        $isObserved = isset($this->_observed);
        parent::attach($observer);

        if (false === $isObserved) {
            if (null !== $this->_key) {
                $this->_key->attach($this);
            }

            if (null !== $this->_value) {
                $this->_value->attach($this);
            }
        }
    }

    /**
     * Triggered if a value of this object is changed.
     *
     * Forward this to the parent document.
     *
     * @param SplSubject $SplSubject
     */
    public function update(SplSubject $SplSubject)
    {
        if (isset($this->_observed)) {
            $this->notify();
        }
    }

    /**
     * Set the key object.
     *
     * @param LuxxPDF_Core_Type_Name $key
     */
    public function setKey(LuxxPDF_Core_Type_Name $key)
    {
        if (null !== $this->_key) {
            if ($this->_key->isObserved()) {
                $this->_key->detach($this);
            }
            $this->_key->cleanUp();
        }

        $this->_key = $key;
        if (isset($this->_observed)) {
            $this->_key->attach($this);
            $this->notify();
        }
    }

    /**
     * Get the key object.
     *
     * @return LuxxPDF_Core_Type_Name
     */
    public function getKey()
    {
        return $this->_key;
    }

    /**
     * Get the key value.
     *
     * @return string
     */
    public function getKeyValue()
    {
        return $this->_key->getValue();
    }

    /**
     * Set the value object.
     *
     * @param mixed $value
     * @throws InvalidArgumentException
     */
    public function setValue($value)
    {
        if (!($value instanceof LuxxPDF_Core_Type_AbstractType)) {
            if ($this->_value !== null) {
                $this->_value->setValue($value);
                return;
            }

            throw new InvalidArgumentException('Parameter should be a value of type LuxxPDF_Core_Type_AbstractType');
        }

        if ($value instanceof LuxxPDF_Core_Type_IndirectObject) {
            $value = new LuxxPDF_Core_Type_IndirectReference($value);
        }

        $oldValue = null;
        if (null !== $this->_value) {
            if ($this->_value->isObserved()) {
                $this->_value->detach($this);
            }
            $oldValue = $this->_value;
        }

        $this->_value = $value;

        if (isset($this->_observed)) {
            $this->_value->attach($this);
            $this->notify();
        }

        if ($oldValue) {
            $oldValue->cleanUp();
        }
    }

    /**
     * Get the value object.
     *
     * @return LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_IndirectReference
     */
    public function getValue()
    {
        return $this->_value;
    }

    /**
     * Ensures the value.
     *
     * @param boolean $forceObservation
     * @return LuxxPDF_Core_Type_AbstractType
     * @see LuxxPDF_Core_Type_AbstractType::ensure()
     */
    public function ensure($forceObservation = null)
    {
        return $this->_value->ensure($forceObservation);
    }

    /**
     * Converts the object to a pdf string.
     *
     * @param LuxxPDF_Core_Document|null $pdfDocument
     * @return string
     */
    public function toPdfString(LuxxPDF_Core_Document $pdfDocument = null)
    {
        return ($this->_key->toPdfString($pdfDocument). $this->_value->toPdfString($pdfDocument));
    }

    /**
     * Writes the type as a formatted PDF string to the document.
     *
     * @param LuxxPDF_Core_Document $pdfDocument
     */
    public function writeTo(LuxxPDF_Core_Document $pdfDocument)
    {
        $this->_key->writeTo($pdfDocument);
        $this->_value->writeTo($pdfDocument);
    }

    /**
     * Converts the PDF data type to a PHP array and returns it.
     *
     * @see LuxxPDF_Core_Type_AbstractType::toPhp()
     * @return array
     */
    public function toPhp()
    {
        return [
            'key' => $this->_key->toPhp(),
            'value' => $this->_value->toPhp()
        ];
    }

    /**
     * Release objects/memory.
     *
     * @see LuxxPDF_Core_Type_AbstractType::cleanUp()
     */
    public function cleanUp()
    {
        if (!isset($this->_observed)) {
            if (null !== $this->_key) {
                $this->_key->detach($this);
                $this->_key->cleanUp();
                $this->_key = null;
            }

            if (null !== $this->_value) {
                $this->_value->detach($this);
                $this->_value->cleanUp();
                $this->_value = null;
            }
        }
    }
}