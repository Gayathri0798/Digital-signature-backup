<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: Stream.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class for handling a ICC profile stream
 *
 * 
 * 
 * 
 * 
 */
class LuxxPDF_Core_IccProfile_Stream
{
    /**
     * The indirect object of this stream
     *
     * @var LuxxPDF_Core_Type_IndirectObjectInterface
     */
    protected $_indirectObject;

    /**
     * A ICC profile parser instance
     *
     * @var LuxxPDF_Core_IccProfile_Parser
     */
    protected $_parser;

    /**
     * Creates an ICC profile stream.
     *
     * @param LuxxPDF_Core_Document $document
     * @param LuxxPDF_Core_Reader_Binary|string $iccProfile A path to a ICC profile or a reader object
     * @return LuxxPDF_Core_IccProfile_Stream
     */
    static public function create(LuxxPDF_Core_Document $document, $iccProfile)
    {
        $parser = new LuxxPDF_Core_IccProfile_Parser($iccProfile);

        $dict = new LuxxPDF_Core_Type_Dictionary();
        $dict['N'] = new LuxxPDF_Core_Type_Numeric($parser->getNumberOfComponents());
        switch ($parser->getNumberOfComponents()) {
            case 1:
                $dict['Alternate'] = new LuxxPDF_Core_Type_Name('DeviceGray', true);
                break;
            case 3:
                $dict['Alternate'] = new LuxxPDF_Core_Type_Name('DeviceRGB', true);
                break;
            case 4:
                $dict['Alternate'] = new LuxxPDF_Core_Type_Name('DeviceCMYK', true);
                break;
        }

        $dict['Filter'] = new LuxxPDF_Core_Type_Name('FlateDecode', true);

        $stream = new LuxxPDF_Core_Type_Stream($dict);
        $parser->getReader()->getReader()->copyTo($stream);

        $object = $document->createNewObject($stream);

        $instance = new self($object);
        $instance->_parser = $parser;

        return $instance;
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $indirectObject
     * @throws InvalidArgumentException
     */
    public function __construct(LuxxPDF_Core_Type_IndirectObjectInterface $indirectObject)
    {
        $stream = $indirectObject->ensure(true);
        if (!$stream instanceof LuxxPDF_Core_Type_Stream) {
            throw new InvalidArgumentException('Parameter should be an indirect object/reference to a stream object.');
        }

        $this->_indirectObject = $indirectObject;
    }

    /**
     * Release resources.
     */
    public function cleanUp()
    {
        $this->_indirectObject = null;
        $this->_parser = null;
    }

    /**
     * Get the indirect object.
     *
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     */
    public function getIndirectObject()
    {
        return $this->_indirectObject;
    }

    /**
     * Get the stream object.
     *
     * @return LuxxPDF_Core_Type_Stream
     */
    public function getStreamObject()
    {
        return $this->_indirectObject->ensure();
    }

    /**
     * Get the stream dictionary.
     *
     * @return LuxxPDF_Core_Type_Dictionary
     */
    protected function _getDictionary()
    {
        return $this->getStreamObject()->getValue();
    }

    /**
     * Get the color component count.
     *
     * @return integer
     */
    public function getColorComponents()
    {
        return $this->_getDictionary()->getValue('N')->getValue();
    }

    /**
     * Get the alternate color space.
     *
     * @return null|LuxxPDF_Core_ColorSpace|LuxxPDF_Core_ColorSpace_DeviceCmyk|LuxxPDF_Core_ColorSpace_DeviceGray|LuxxPDF_Core_ColorSpace_DeviceRgb|LuxxPDF_Core_ColorSpace_IccBased|LuxxPDF_Core_ColorSpace_Separation
     */
    public function getAlternate()
    {
        $alternate = $this->_getDictionary()->getValue('Alternate');
        if (null === $alternate) {
            return null;
        }

        return LuxxPDF_Core_ColorSpace::createByDefinition($alternate);
    }

    /**
     * Set the alternate color space.
     *
     * @param LuxxPDF_Core_ColorSpace $colorSpace
     */
    public function setAlternate(LuxxPDF_Core_ColorSpace $colorSpace = null)
    {
        $dict = $this->_getDictionary();
        if (null === $colorSpace) {
            $dict->offsetUnset('Alternate');
            return;
        }

        if ($colorSpace instanceof LuxxPDF_Core_Resource) {
            $dict->offsetSet('Alternate', $colorSpace->getIndirectObject());
            return;
        }

        $dict->offsetSet('Alternate', $colorSpace->getPdfValue());
    }

    /**
     * Get a parser instance for this ICC profile stream.
     *
     * @return LuxxPDF_Core_IccProfile_Parser
     */
    public function getParser()
    {
        if (null === $this->_parser) {
            $stringReader = new LuxxPDF_Core_Reader_String($this->getStreamObject()->getStream());
            $reader = new LuxxPDF_Core_Reader_Binary($stringReader);
            $this->_parser = new LuxxPDF_Core_IccProfile_Parser($reader);
        }

        return $this->_parser;
    }
}