<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Contents.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * A class representing a pages content
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Contents
    implements Countable, LuxxPDF_Core_Canvas_StreamProxyInterface
{
    /**
     * The page object to which this helper depends to
     * 
     * @var LuxxPDF_Core_Document_Page
     */
    protected $_page;
    
    /**
     * The current content stream offset
     * 
     * @var integer
     */
    protected $_currentOffset;
    
    /**
     * The current active content stream
     * 
     * @var LuxxPDF_Core_Type_Stream
     */
    protected $_currentStream;
    
    /**
     * Flag saying if the content is already encapsulated in a graphic state
     *  
     * @var boolean
     */
    protected $_encapsulatedInGraphicState = false;

    /**
     * The constructor.
     * 
     * @param LuxxPDF_Core_Document_Page $page
     */
    public function __construct(LuxxPDF_Core_Document_Page $page)
    {
        $this->_page = $page;
    }

    /**
     * Release memory/resources.
     */
    public function cleanUp()
    {
        $this->_page = null;
        $this->_currentStream = null;
    }

    /**
     * Writes a string to the stream object.
     *
     * @param string $bytes
     */
    public function write($bytes)
    {
        $stream = $this->getStreamObject(true);
    	$stream->write($bytes);
    }

    /**
     * Clears the stream object.
     */
    public function clear()
    {
        for ($offset = 0, $count = $this->count(); $offset < $count; $offset++) {
            $stream = $this->getStreamObjectByOffset($offset);
            if (false !== $stream) {
                $stream->clear();
            }
        }
    }
    
    /**
     * Gets the count of contents streams available for this page.
     * 
     * @return integer
     */
    public function count()
    {
    	$contents = $this->_page->getAttribute('Contents', false);
    	if (null === $contents) {
            return 0;
        }
    
    	$contents = $contents->ensure();
    	if ($contents instanceof LuxxPDF_Core_Type_Array) {
            return $contents->count();
        }
    
    	return 1;
    }

    /**
     * Get the stream object.
     *
     * @param bool $create
     * @return bool|LuxxPDF_Core_Type_Stream
     */
    public function getStreamObject($create = false)
    {
    	if (null === $this->_currentStream) {
            $stream = $this->getLastStreamObject($create, true);
    		if (false === $stream) {
                return false;
            }
    	}

    	return $this->_currentStream;
    }

    /**
     * Get the stream content.
     *
     * @return string
     */
    public function getStream()
    {
        $streams = [];
        
        for ($offset = 0, $count = $this->count(); $offset < $count; $offset++) {
        	$streamObject = $this->getStreamObjectByOffset($offset);
        	if ($streamObject !== false) {
        		$streams[] = $streamObject->getStream();
        	}
        }
        
        return implode("\n", $streams);
    }
    
    /**
     * Get a stream by offset in the contents array.
     *
     * @param int $offset
     * @param bool $setActive
     * @return boolean|LuxxPDF_Core_Type_Stream
     */
    public function getStreamObjectByOffset($offset = 0, $setActive = true)
    {
        $contents = $this->_page->getAttribute('Contents', false);
        
        if (null === $contents) {
            return false;
        }
        
        $contents = $contents->ensure(true);
        if (!($contents instanceof LuxxPDF_Core_Type_Array)) {
            if ($offset !== 0) {
                return false;
            }
            
            $stream = $contents;
        } else {
            $stream = $contents->offsetGet($offset);
            if (null === $stream) {
                return false;
            }

            $stream = $stream->ensure(true);
        }

        if ($setActive) {
            $this->_currentOffset = $offset;
        	$this->_currentStream = $stream;
        }

        if (!($stream instanceof LuxxPDF_Core_Type_Stream)) {
            return false;
        }
        
        return $stream;
    }
    
    /**
     * Get and/or create the last stream.
     * 
     * @param boolean $create
     * @param boolean $setActive
     * @return boolean|LuxxPDF_Core_Type_Stream
     */
    public function getLastStreamObject($create = false, $setActive = true)
    {
        $count = $this->count();
        if ($count === 0 || ($stream = $this->getStreamObjectByOffset($count - 1, $setActive)) === false) {
            if (false === $create) {
                return false;
            }
            return $this->pushStream($setActive)->ensure(true);
        }

        return $stream;
    }
    
    /**
     * Checks if the last content stream is active.
     * 
     * @return boolean
     */
    public function isLastStreamActive()
    {
        return $this->_currentOffset === ($this->count() - 1);
    }

    /**
     * Method for adding streams to the Contents entry.
     * 
     * @param integer|null $beforeIndex
     * @param boolean $setActive
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $streamObject
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     */
    protected function _addStream($beforeIndex, $setActive = true, LuxxPDF_Core_Type_IndirectObjectInterface $streamObject = null)
    {
        $pageDict = $this->_page->getPageObject(true)->ensure(true);
        $contents = $this->_page->getAttribute('Contents', false);
        if (null === $contents) {
        	$contents = new LuxxPDF_Core_Type_Array();
        	$pageDict->offsetSet('Contents', $contents);
        } else if (!$contents->ensure(true) instanceof LuxxPDF_Core_Type_Array) {
            $contents = new LuxxPDF_Core_Type_Array([clone $contents->getValue()]);
            $pageDict->offsetSet('Contents', $contents);
        } else {
            $contents = $contents->ensure(true);
        }
        
        if (null === $streamObject) {
            $document = $this->_page->getPageObject(true)->getOwnerPdfDocument();
            $stream = new LuxxPDF_Core_Type_Stream();
        	$stream->getValue()->offsetSet('Filter', new LuxxPDF_Core_Type_Name('FlateDecode', true));
        	$streamObject = $document->createNewObject($stream);
        }
        
        if ($beforeIndex === null) {
            $contents->push($streamObject);
        } else {
            $contents->insertBefore($streamObject, $beforeIndex);
        }

        if (true === $setActive) {
        	$this->_currentOffset = $beforeIndex === null ? $contents->count() - 1 : $beforeIndex;
        	$this->_currentStream = $streamObject->ensure();
        }
        
        return $streamObject;
    }
    
    /**
     * Append a stream to the end of the Contents array.
     * 
     * @param boolean $setActive
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $streamObject
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     */
    public function pushStream($setActive = true, LuxxPDF_Core_Type_IndirectObjectInterface $streamObject = null)
    {
        return $this->_addStream(null, $setActive, $streamObject);
    }
    
    /**
     * Prepend a stream to the beginning of the Contents array.
     * 
     * @param boolean $setActive
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $streamObject
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     */
    public function prependStream($setActive = true, LuxxPDF_Core_Type_IndirectObjectInterface $streamObject = null)
    {
        return $this->_addStream(0, $setActive, $streamObject);
    }
    
    /**
     * Encapsulate the existing content stream(s) in separate graphic state operators.
     * 
     * @param boolean $force
     */
    public function encapsulateExistingContentInGraphicState($force = false)
    {
        if (false === $this->_encapsulatedInGraphicState || true === $force) {
            $document = $this->_page->getPageObject(true)->getOwnerPdfDocument();
            if (!$document->hasCache(LuxxPDF_Core_Document::CACHE_ENCAPSULATED_CONTENT_STREAMS, 'prepend')) {
                $stream = $this->prependStream();

                $document->addCache(LuxxPDF_Core_Document::CACHE_ENCAPSULATED_CONTENT_STREAMS, 'prepend', $stream);
                $stream = $stream->ensure(true);
                $stream->setStream(' q ');
            } else {
                $this->prependStream(true,
                    $document->getCache(LuxxPDF_Core_Document::CACHE_ENCAPSULATED_CONTENT_STREAMS, 'prepend')
                );
            }
            
            $stream = $this->pushStream()->ensure(true);
            $stream->setStream(' Q ');
            
            $this->_encapsulatedInGraphicState = true;
        }
    }
}