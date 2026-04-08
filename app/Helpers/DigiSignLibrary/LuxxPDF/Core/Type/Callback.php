<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Callback.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * This class acts like a proxy for all available LuxxPDF_Core_Type_* classes
 *
 * The class allows a developer to attach callbacks before and/or after any
 * native method of the original type instance.
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Callback extends LuxxPDF_Core_Type_AbstractType
{
    /**
     * @var LuxxPDF_Core_Type_AbstractType
     */
    protected $_value;

    /**
     * @var callback
     */
    protected $_callbacks;

    /** @noinspection PhpMissingParentConstructorInspection */

    /**
     * Constructor.
     *
     * @param LuxxPDF_Core_Type_AbstractType $value
     */
    public function __construct(LuxxPDF_Core_Type_AbstractType $value)
    {
        $this->_value = $value;
        unset($this->_observed);
    }

    /**
     * Add a callback before or after a specific method call.
     *
     * @param string $method
     * @param callback $callback
     * @param bool $before
     * @throws InvalidArgumentException
     */
    public function addCallback($method, $callback, $before = true)
    {
        if (!method_exists($this->_value, $method)) {
            throw new InvalidArgumentException('Unknown method ' . get_class($this->_value) . '::' . $method);
        }

        $this->_callbacks[($before ? 'before_' : 'after_') . $method] = $callback;
    }

    /**
     * Implementation of __clone().
     *
     * @internal
     */
    public function __clone()
    {
        $this->_value = clone $this->_value;
    }

    /**
     * Overloads all method calls.
     *
     * @param string $method
     * @param array $arguments
     * @return mixed
     * @throws BadMethodCallException
     */
    public function __call($method, array $arguments)
    {
        if (method_exists($this->_value, $method)) {
            if (isset($this->_callbacks['before_' . $method])) {
                call_user_func_array($this->_callbacks['before_' . $method], [$this->_value, &$arguments, $method]);
            }

            $return = call_user_func_array([$this->_value, $method], $arguments);

            if (isset($this->_callbacks['after_' . $method])) {
                call_user_func_array($this->_callbacks['after_' . $method], [$this->_value, &$arguments, &$return, $method]);
            }

            return $return;
        }

        throw new BadMethodCallException('Unknown method: ' . get_class($this->_value) . '::' . $method);
    }

    /**
     * Sets the value of the PDF type.
     *
     * @param mixed $value
     */
    public function setValue($value)
    {
        $this->__call('setValue', [$value]);
    }

    /**
     * Gets the PDF value.
     *
     * @return mixed
     */
    public function getValue()
    {
        return $this->__call('getValue', []);
    }

    /**
     * Returns the type as a formatted PDF string.
     *
     * @param LuxxPDF_Core_Document|null $pdfDocument
     * @return string
     */
    public function toPdfString(LuxxPDF_Core_Document $pdfDocument = null)
    {
        return $this->__call('toPdfString', [$pdfDocument]);
    }

    /**
     * Writes the type as a formatted PDF string to the document.
     *
     * @param LuxxPDF_Core_Document $pdfDocument
     */
    public function writeTo(LuxxPDF_Core_Document $pdfDocument)
    {
        $this->__call('writeTo', [$pdfDocument]);
    }

    /**
     * Converts the PDF data type to a PHP data type and returns it.
     *
     * @return mixed
     */
    public function toPhp()
    {
        return $this->__call('toPhp', []);
    }

    /**
     * Release resources/memory.
     */
    public function cleanUp()
    {
        $this->_value->cleanUp();
        $this->_value = null;
    }
}