<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: ObjectStream.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing an object stream object.
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_ObjectStream extends LuxxPDF_Core_Type_Stream
implements LuxxPDF_Core_Type_Owner
{
    /**
     * The stream parser instance.
     *
     * @var LuxxPDF_Core_Parser_Pdf
     */
    private $_parser;

    /**
     * An array of object offsets in the stream keyed by object ids.
     *
     * @var array
     */
    private $_objectOffsets = [];

    /**
     * The document instance to which this object stream belongs to.
     *
     * @var LuxxPDF_Core_Type_Owner
     */
    private $_owner;

    /**
     * Defines if a inner object had triggered a change to invalid the state of this object stream.
     *
     * @var bool
     */
    private $_valid = true;

    /**
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        if (null !== $this->_parser) {
            $this->_parser->cleanUp();
            $this->_parser = null;
        }
        parent::cleanUp();
    }

    /**
     * Set the owner instance.
     *
     * @param LuxxPDF_Core_Type_Owner $owner
     */
    public function setOwner(LuxxPDF_Core_Type_Owner $owner)
    {
        $this->_owner = $owner;
    }

    /**
     * Get the owner instance.
     *
     * @return LuxxPDF_Core_Type_Owner
     */
    public function getOwner()
    {
        return $this->_owner;
    }

    /**
     * Get the document instance.
     *
     * @return LuxxPDF_Core_Document
     */
    public function getOwnerPdfDocument()
    {
        return $this->_owner->getOwnerPdfDocument();
    }

    /**
     * Get the stream parser.
     *
     * @return LuxxPDF_Core_Parser_Pdf
     */
    protected function _getParser()
    {
        if ($this->_parser === null) {
            $dict = $this->getValue();
            $firstPos = $dict->getValue('First')->getValue();
            $this->_parser = new LuxxPDF_Core_Parser_Pdf(
                new LuxxPDF_Core_Reader_String(substr($this->getStream(), $firstPos))
            );
            $this->_parser->setOwner($this);
        }

        return $this->_parser;
    }

    /**
     * Get the offset value for a specific object id.
     *
     * @param integer $objectId
     * @return integer
     * @throws LuxxPDF_Core_Document_ObjectNotFoundException
     */
    protected function _getObjectOffset($objectId)
    {
        $offsets = $this->getOffsets();

        if (!isset($offsets[$objectId])) {
            throw new LuxxPDF_Core_Document_ObjectNotFoundException(
                sprintf('Position of object (%s) not found.', $objectId)
            );
        }

        return $offsets[$objectId];
    }

    /**
     * Get the offsets of all objects in this object stream.
     *
     * @return array
     */
    public function getOffsets()
    {
        if (count($this->_objectOffsets) === 0) {
            $dict = $this->getValue();
            $firstPos = $dict->getValue('First')->getValue();
            $objectCount = $dict->getValue('N')->getValue();

            $stream = $this->getStream();
            $pairs = rtrim(substr($stream, 0, $firstPos));
            $pairs = preg_split('/\s/', $pairs, $objectCount * 2, PREG_SPLIT_NO_EMPTY);

            $this->_objectOffsets = [];
            for ($i = 0; $i < count($pairs); $i += 2) {
                $this->_objectOffsets[(int)$pairs[$i]] = (int)$pairs[$i + 1];
            }
        }

        return $this->_objectOffsets;
    }

    /**
     * Resolves an indirect object in this object stream.
     *
     * @param integer $objectId
     * @return LuxxPDF_Core_Type_IndirectObject
     * @throws LuxxPDF_Core_Document_ObjectNotFoundException
     * @throws LuxxPDF_Core_Exception
     */
    public function resolveIndirectObject($objectId)
    {
        $objectId = (int)$objectId;
        $parser = $this->_getParser();
        $parser->reset($this->_getObjectOffset($objectId));
        $value = $parser->readValue();

        $object = new LuxxPDF_Core_Type_IndirectObject($value, $this, $objectId, 0);
        
        return $object;
    }

    /**
     * Triggered if a value of this object is changed. Forward this to the document in that case.
     *
     * A stream can only be observed by an indirect object.
     *
     * So let's check the observers for this type and forward it to its owning document instance
     * until we manage creation of object streams.
     *
     * @param SplSubject $SplSubject
     */
    public function update(SplSubject $SplSubject)
    {
        if (!isset($this->_observed)) {
            return;
        }

        if ($SplSubject instanceof LuxxPDF_Core_Type_IndirectObject && $SplSubject->getOwner() === $this) {
            $this->_valid = false;
            $observers = $this->_observers;
            foreach ($observers AS $observer) {
                if ($observer instanceof LuxxPDF_Core_Type_IndirectObject) {
                    $observer->getOwner()->update($SplSubject);
                } /* should never be reached
                else {
                    $observer->update($this);
                }*/
            }
        } else {
            $this->notify();
        }
    }

    /**
     * Checks whether an object of this objects stream was changed or not.
     *
     * @return bool
     */
    public function isValid()
    {
        return $this->_valid;
    }
}