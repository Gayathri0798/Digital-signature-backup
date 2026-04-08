<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: IccBased.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * ICCBased Color Space
 *
 * 
 * 
 * 
 * @subpackage ColorSpace
 * 
 */
class LuxxPDF_Core_ColorSpace_IccBased
    extends LuxxPDF_Core_ColorSpace
    implements LuxxPDF_Core_Resource
{
    /**
     * Creates an instance of this color space.
     *
     * @param LuxxPDF_Core_IccProfile_Stream $iccStream
     * @return LuxxPDF_Core_ColorSpace_IccBased
     */
    static public function create(LuxxPDF_Core_IccProfile_Stream $iccStream)
    {
        return new self(new LuxxPDF_Core_Type_Array([
            new LuxxPDF_Core_Type_Name('ICCBased'),
            $iccStream->getIndirectObject()
        ]));
    }

    /**
     * Release profile stream instances by a document instance.
     *
     * @param LuxxPDF_Core_Document $document
     */
    static public function freeCache(LuxxPDF_Core_Document $document)
    {
        $document->clearCache(LuxxPDF_Core_Document::CACHE_ICC_PROFILE);
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Type_AbstractType $definition
     * @throws InvalidArgumentException
     */
    public function __construct(LuxxPDF_Core_Type_AbstractType $definition)
    {
        parent::__construct($definition);

        if (!$this->_value instanceof LuxxPDF_Core_Type_Array) {
            throw  new InvalidArgumentException('IccBased color space needs to be defined by an array.');
        }

        if ($this->getFamily() !== 'ICCBased') {
            throw new InvalidArgumentException('ICCBased color space has to be named "ICCBased".');
        }

        if (!$this->getPdfValue()->offsetGet(1)->ensure() instanceof LuxxPDF_Core_Type_Stream) {
            throw new InvalidArgumentException("ICCBased color space needs a ICC profile (stream object) in it's definition.");
        }
    }

    /**
     * Get an instance of the ICC Profile stream.
     *
     * @return LuxxPDF_Core_IccProfile_Stream
     */
    public function getIccProfileStream()
    {
        /** @var LuxxPDF_Core_Type_IndirectObjectInterface $indirectObject */
        $indirectObject = $this->getPdfValue()->offsetGet(1);

        $ident = $indirectObject->getObjectIdent();
        $document = $indirectObject->getOwnerPdfDocument();
        if ($document->hasCache(LuxxPDF_Core_Document::CACHE_ICC_PROFILE, $ident)) {
            return $document->getCache(LuxxPDF_Core_Document::CACHE_ICC_PROFILE, $ident);
        }

        $stream = new LuxxPDF_Core_IccProfile_Stream($indirectObject);
        $document->addCache(LuxxPDF_Core_Document::CACHE_ICC_PROFILE, $ident, $stream);

        return $stream;
    }

    /**
     * Gets an indirect object for this color space dictionary.
     *
     * @see LuxxPDF_Core_Resource::getIndirectObject()
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     * @throws InvalidArgumentException
     */
    public function getIndirectObject(LuxxPDF_Core_Document $document = null)
    {
        if (null === $this->_indirectObject) {
            if (null === $document) {
                throw new InvalidArgumentException('To initialize a new object $document parameter is not optional!');
            }

            $this->_indirectObject = $document->createNewObject($this->getPdfValue());
        }

        return $this->_indirectObject;
    }

    /**
     * Get the resource type of an implementation.
     *
     * @return string
     */
    public function getResourceType()
    {
        return LuxxPDF_Core_Resource::TYPE_COLOR_SPACE;
    }

    /**
     * Get the alternate color space.
     *
     * @return null|LuxxPDF_Core_ColorSpace|LuxxPDF_Core_ColorSpace_DeviceCmyk|LuxxPDF_Core_ColorSpace_DeviceGray|LuxxPDF_Core_ColorSpace_DeviceRgb|LuxxPDF_Core_ColorSpace_IccBased|LuxxPDF_Core_ColorSpace_Separation|string
     */
    public function getAlternateColorSpace()
    {
        $stream = $this->getPdfValue()->offsetGet(1)->ensure();
        $dict = $stream->getValue();

        if (!$dict->offsetExists('Alternate')) {
            return null;
        }

        $colorSpace =  $dict->offsetGet('Alternate')->ensure()->getValue();

        return LuxxPDF_Core_ColorSpace::createByDefinition($colorSpace);
    }

    /**
     * Get the color components of this color space.
     *
     * @return integer
     */
    public function getColorComponents()
    {
        $stream = $this->getPdfValue()->offsetGet(1)->ensure();
        $dict = $stream->getValue();

        return $dict->offsetGet('N')->ensure()->getValue();
    }

    /**
     * Get the default decode array of this color space.
     *
     * @return array
     */
    public function getDefaultDecodeArray()
    {
        $stream = $this->getPdfValue()->offsetGet(1)->ensure();
        $dict = $stream->getValue();

        if ($dict->offsetExists('Range')) {
            return $dict->offsetGet('Range')->ensure()->toPhp();
        }

        $result = [];
        for ($i = 0; $i < $this->getColorComponents(); $i++) {
            $result[] = 0.;
            $result[] = 1.;
        }

        return $result;
    }
}