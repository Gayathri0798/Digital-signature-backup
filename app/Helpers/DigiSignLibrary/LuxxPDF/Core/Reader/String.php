<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Reader
 * 
 * @version    $Id: String.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class for a string reader
 *
 * 
 * 
 * 
 * @subpackage Reader
 * 
 */
class LuxxPDF_Core_Reader_String
    extends LuxxPDF_Core_Reader_Stream
    implements LuxxPDF_Core_Reader_ReaderInterface
{
    /**
     * The complete string.
     *
     * @var string
     */
    protected $_string = '';

    /**
     * The constructor.
     *
     * @param string $string
     */
    public function __construct($string)
    {
        $this->setString($string);
    }

    public function __sleep()
    {
        $this->_string = $this->getString();
        return ['_string'];
    }

    public function __wakeup()
    {
        $this->setString($this->_string);
        $this->_string = '';
    }

    /**
     * Returns the complete string.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->getString();
    }

    /**
     * Set the string.
     *
     * @param string $string
     */
    public function setString($string)
    {
        $stream = fopen('php://temp', 'wb+');
        fwrite($stream, $string);

        $this->_setStream($stream);
    }

    /**
     * Get the complete string.
     *
     * @return string
     */
    public function getString()
    {
        $pos = $this->getPos();
        rewind($this->_stream);

        $string = stream_get_contents($this->_stream);

        $this->reset($pos);

        return $string;
    }

    /**
     * Close the file handle.
     *
     * @see LuxxPDF_Core_Reader_ReaderInterface::cleanUp()
     */
    public function cleanUp()
    {
        if (is_resource($this->_stream)) {
            fclose($this->_stream);
        }
    }
}