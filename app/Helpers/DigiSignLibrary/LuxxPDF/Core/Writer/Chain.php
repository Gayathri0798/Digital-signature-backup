<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: Chain.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * A writer class which chains different writer objects
 *
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
class LuxxPDF_Core_Writer_Chain
    extends LuxxPDF_Core_Writer_AbstractWriter
    implements LuxxPDF_Core_Writer_WriterInterface
{
    /**
     * Writer instances
     *
     * @var LuxxPDF_Core_Writer_WriterInterface[]
     */
    protected $_writers = [];

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface[] $writers An array of writer instances
     */
    public function __construct(array $writers = [])
    {
        foreach ($writers AS $writer) {
            $this->addWriter($writer);
        }
    }

    /**
     * Add a writer object to the chain.
     *
     * @param LuxxPDF_Core_Writer_WriterInterface $writer
     */
    public function addWriter(LuxxPDF_Core_Writer_WriterInterface $writer)
    {
        $this->_writers[] = $writer;
    }

    /**
     * Method which should/will be called when the writing process starts.
     *
     * @throws LuxxPDF_Core_Writer_Exception
     */
    public function start()
    {
        if (0 === count($this->_writers)) {
            throw new LuxxPDF_Core_Writer_Exception('No writers found!');
        }

        foreach ($this->_writers AS $writer) {
            $writer->start();
        }

        parent::start();
    }

    /**
     * Forward the string to the registered writer objects.
     *
     * @param string $s
     */
    public function write($s)
    {
        foreach ($this->_writers AS $writer) {
            $writer->write($s);
        }
    }

    /**
     * Forward the finish() call to the registered writer objects.
     */
    public function finish()
    {
        foreach ($this->_writers AS $writer) {
            $writer->finish();
        }
        parent::finish();
    }

    /**
     * Proxy method for the getPos() method.
     *
     * @see LuxxPDF_Core_Writer_WriterInterface::getPos()
     */
    public function getPos()
    {
        reset($this->_writers);
        $writer = current($this->_writers);
        return $writer->getPos();
    }

    /**
     * Forwards the cleanUp() call to the registered writer objects.
     *
     * @see LuxxPDF_Core_Writer_AbstractWriter::cleanUp()
     */
    public function cleanUp()
    {
        foreach ($this->_writers AS $writer) {
            $writer->cleanUp();
        }

        parent::cleanUp();
    }
}