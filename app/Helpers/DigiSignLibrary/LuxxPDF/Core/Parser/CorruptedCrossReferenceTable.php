<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Parser
 * 
 * @version    $Id: CorruptedCrossReferenceTable.php 1451 2020-04-02 10:56:12Z  $
 */

/**
 * A PDF cross reference parser for corrupted pdfs
 *
 * 
 * 
 * 
 * @subpackage Parser
 * 
 */
class LuxxPDF_Core_Parser_CorruptedCrossReferenceTable
    extends LuxxPDF_Core_Document_CrossReferenceTable
    implements LuxxPDF_Core_Parser_CrossReferenceTable_CrossReferenceTableInterface
{
    /**
     * The PDF parser instance
     *
     * @var LuxxPDF_Core_Parser_Pdf
     */
    protected $_parser;

    /**
     * The trailer dictionary
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_trailer;

    /**
     *
     * @var null
     */
    protected $_matchedPositions = [
        '/Catalog' => null,
        '~/XRef\s+~' => null,
        '~/Type\s*/Info~m' => null,
    ];

    /**
     * Object offsets in the parser File
     *
     * @var array
     */
    protected $_parserObjectOffsets = [];

    /**
     * The offset of the last found object
     *
     * @var int
     */
    protected $_lastObjectOffset;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Parser_Pdf $parser
     * @throws LuxxPDF_Core_Exception
     * @throws LuxxPDF_Core_Parser_CrossReferenceTable_Exception
     * @throws LuxxPDF_Core_Parser_Pdf_InvalidTokenException
     */
    public function __construct(LuxxPDF_Core_Parser_Pdf $parser)
    {
        $this->_parser = $parser;
        $this->_screen();

        if ($this->_matchedPositions['~/XRef\s+~'] !== null) {
            throw new LuxxPDF_Core_Parser_CrossReferenceTable_Exception(
                'The cross-reference table seems to be compressed and corrupted. A repair is not possible.'
            );
        }

        // ensure that the last object can be read:
        $parser->reset($this->_lastObjectOffset);
        if ($parser->readValue() === false) {
            throw new LuxxPDF_Core_Parser_CrossReferenceTable_Exception(
                'This document seems to be incomplete and cannot be repaired.'
            );
        }
    }

    /**
     * Check if the xref table uses compressed xref streams.
     *
     * @return boolean
     */
    public function isCompressed()
    {
        return false;
    }

    /**
     * Get all defined object ids.
     *
     * @return array
     */
    public function getDefinedObjectIds()
    {
        $objects = array_keys($this->_parserObjectOffsets);
        sort($objects);
        unset($objects[0]);

        return $objects;
    }

    /**
     * Get the generation number by an object id.
     *
     * @param integer $objectId
     * @return integer|boolean
     */
    public function getGenerationNumberByObjectId($objectId)
    {
        $offset = $this->getParserOffsetFor($objectId);
        if ($offset !== false) {
            // check for free entry
            return key($this->_parserObjectOffsets[$objectId]);
        }

        return parent::getGenerationNumberByObjectId($objectId);
    }

    /**
     * Screens the file for objects and keywords.
     */
    protected function _screen()
    {
        $start = 0;
        $bufferLen = 10000;

        $reader = $this->_parser->getReader();
        $reader->reset($start, $bufferLen);

        while (($buffer = $reader->getBuffer()) != '') {
            $newStart = $this->_extractObjectIds($buffer, $start);
            $this->_extractTrailers($buffer, $start);
            $this->_matchKeywords($buffer, $start);

            $start += $bufferLen / 2;
            $start = max($start, $newStart);
            $reader->reset($start, $bufferLen);
        }

        ksort($this->_parserObjectOffsets);
    }

    /**
     * Extracts object ids and their offsets from a buffer.
     *
     * @param string $buffer
     * @param int $start
     * @return int
     */
    protected function _extractObjectIds($buffer, $start)
    {
        $delemitters = preg_quote("\x00\x09\x0A\x0C\x0D\x20()<>[]", '/');

        preg_match_all(
            '/(\d+)[' . $delemitters . ']+(\d+)[' . $delemitters . ']+obj/U',
            $buffer,
            $match,
            PREG_OFFSET_CAPTURE
        );

        $newStart = $start;
        if (count($match) > 0) {
            foreach ($match[0] as $key => $data) {
                $objId = (int)$match[1][$key][0];
                $generation = (int)$match[2][$key][0];

                if (!isset($this->_parserObjectOffsets[$objId])) {
                    $this->_parserObjectOffsets[$objId] = [];
                }

                $lastFound = $data[1];

                $this->_lastObjectOffset = $start + $lastFound;

                $this->_parserObjectOffsets[$objId][$generation] = [
                    $this->_lastObjectOffset, $generation
                ];

                $newStart = max($newStart, $this->_lastObjectOffset + strlen($data[0]));

                $this->_maxObjId = max($this->_maxObjId, $objId);
            }
        }

        return $newStart;
    }

    /**
     * Extracts trailer information from a buffer.
     *
     * @param string $buffer
     * @param int $start
     * @throws LuxxPDF_Core_Exception
     */
    protected function _extractTrailers($buffer, $start)
    {
        if (false !== ($pos = strpos($buffer, 'trailer'))) {
            $this->_parser->reset($start + $pos + 7);
            // read trailer
            try {
                $trailer = $this->_parser->readValue('LuxxPDF_Core_Type_Dictionary');
            } catch (LuxxPDF_Core_Parser_Pdf_InvalidTokenException $e) {
                return;
            }

            if ($this->_trailer === null) {
                $this->_trailer = $trailer;
            } else {
                foreach (['Size', 'Root', 'Encrypt', 'Info', 'ID'] AS $key) {
                    if (!$this->_trailer->offsetExists($key) && $trailer->offsetExists($key)) {
                        $this->_trailer->offsetSet($key, $trailer->offsetGet($key));
                    }
                }
            }
        }
    }

    /**
     * Extracts offsets for specific keywords from a buffer.
     *
     * @param string $buffer
     * @param int $start
     */
    protected function _matchKeywords($buffer, $start)
    {
        foreach (array_keys($this->_matchedPositions) AS $searchFor) {
            if ($searchFor[0] === '~') {
                if (preg_match_all($searchFor, $buffer, $match, PREG_OFFSET_CAPTURE) === 0) {
                    continue;
                }

                $pos = $match[0][count($match[0]) - 1][1];

            } else if (($pos = strrpos($buffer, $searchFor)) === false) {
                continue;
            }

            $this->_matchedPositions[$searchFor] = $start + $pos;
        }
    }

    /**
     * Ensures that a trailer dictionary exists or is created.
     *
     * @throws LuxxPDF_Core_Parser_CrossReferenceTable_Exception
     * @throws LuxxPDF_Core_Type_IndirectReference_Exception
     */
    public function ensureTrailer()
    {
        if (null === $this->_trailer) {
            $this->_trailer = new LuxxPDF_Core_Type_Dictionary();
        }

        $this->_trailer['Size'] = new LuxxPDF_Core_Type_Numeric($this->_maxObjId);

        // Find Root
        if ($this->_matchedPositions['/Catalog'] === null) {
            throw new LuxxPDF_Core_Parser_CrossReferenceTable_Exception('No trailer nor root object found.');
        }

        $offsets = [];
        foreach ($this->_parserObjectOffsets AS $objId => $generations) {
            $last = end($generations);
            $offsets[$last[0]] = [$objId, $last[1]];
        }
        ksort($offsets, true);

        $lastObjData = [];
        $root = null;
        foreach ($offsets AS $offset => $objData) {
            if ($offset > $this->_matchedPositions['/Catalog']) {
                $root = new LuxxPDF_Core_Type_IndirectReference($lastObjData[0], $lastObjData[1], $this->_parser->getOwner());
                break;
            }
            $lastObjData = $objData;
        }

        if ($root === null) {
            $tmpRoot = new LuxxPDF_Core_Type_IndirectReference($lastObjData[0], $lastObjData[1], $this->_parser->getOwner());
            if (LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($tmpRoot->ensure(), 'Type', 'Catalog')) {
                $root = $tmpRoot;
            }
        }

        if ($root === null) {
            throw new LuxxPDF_Core_Parser_CrossReferenceTable_Exception('No trailer nor root object found.');
        }

        $this->_trailer['Root'] = $root;

        // Update Info if not already set in the trailer
        if (!$this->_trailer->offsetExists('Info') && isset($this->_matchedPositions['~/Type\s*/Info~m'])) {
            $info = null;
            $lastObjData = [];
            foreach ($offsets AS $offset => $objData) {
                if ($offset > $this->_matchedPositions['~/Type\s*/Info~m']) {
                    $info = new LuxxPDF_Core_Type_IndirectReference($lastObjData[0], $lastObjData[1], $this->_parser->getOwner());
                    break;
                }
                $lastObjData = $objData;
            }

            if ($info === null) {
                $info = new LuxxPDF_Core_Type_IndirectReference($lastObjData[0], $lastObjData[1], $this->_parser->getOwner());
            }

            $this->_trailer['Info'] = $info;
        }
    }

    /**
     * Returns the offset position for a specific object.
     *
     * @param int $objectId
     * @param int|null $generation
     * @return bool|int
     */
    public function getParserOffsetFor($objectId, $generation = null)
    {
        $offsetExists = isset($this->_parserObjectOffsets[$objectId]);
        if (
            ($generationExists = ($offsetExists && isset($this->_parserObjectOffsets[$objectId][$generation]))) ||
            ($offsetExists && $generation === null)
        ) {
            return $generationExists
                ? $this->_parserObjectOffsets[$objectId][$generation]
                : current($this->_parserObjectOffsets[$objectId]);
        }

        return false;
    }

    /**
     * Returns the trailer dictionary.
     *
     * @return LuxxPDF_Core_Type_Dictionary
     */
    public function getTrailer()
    {
        return $this->_trailer;
    }
}