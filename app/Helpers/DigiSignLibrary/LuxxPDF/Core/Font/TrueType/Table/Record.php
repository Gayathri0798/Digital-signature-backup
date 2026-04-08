<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 * @version    $Id: Record.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A record in a TrueType file
 *
 * 
 * 
 * 
 * @subpackage Font
 * 
 */
class LuxxPDF_Core_Font_TrueType_Table_Record
{
    /**
     * The true type file
     *
     * @var LuxxPDF_Core_Font_TrueType_File
     */
    protected $_file;

    /**
     * The offset of the table
     *
     * @var integer
     */
    protected $_offset;

    /**
     * The length of the table
     *
     * @var null|integer
     */
    protected $_length;

    /**
     * The class name representing this type of table
     *
     * @var null|string
     */
    protected $_className;

    /**
     * The table instance
     *
     * @var LuxxPDF_Core_Font_TrueType_Table
     */
    protected $_table;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Font_TrueType_File $file
     * @param integer $offset
     * @param null|integer $length
     * @param null|string $className
     */
    public function __construct(
        LuxxPDF_Core_Font_TrueType_File $file,
        $offset,
        $length = null,
        $className = null
    )
    {
        $this->_file = $file;
        $this->_offset = $offset;
        $this->_length = $length;
        $this->_className = $className;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        if ($this->_table !== null) {
            $this->_table->cleanUp();
            $this->_table = null;
        }
    }

    /**
     * Get the TrueType file.
     *
     * @return LuxxPDF_Core_Font_TrueType_File
     */
    public function getFile()
    {
        return $this->_file;
    }

    /**
     * Get the table offset.
     *
     * @return int
     */
    public function getOffset()
    {
        return $this->_offset;
    }

    /**
     * Get the length of the table.
     *
     * @return int|null
     */
    public function getLength()
    {
        return $this->_length;
    }

    /**
     * Get the class name for this type of table.
     *
     * @return null|string
     */
    public function getClassName()
    {
        return $this->_className;
    }

    /**
     * Get the table instance for this record.
     *
     * @return LuxxPDF_Core_Font_TrueType_Table
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function getTable()
    {
        if (null !== $this->_table) {
            return $this->_table;
        }

        if (class_exists($this->_className)) {
            $this->_table = new $this->_className($this);
            return $this->_table;
        }

        throw new LuxxPDF_Exception_NotImplemented(
            sprintf('Access to this table is not implemented.')
        );
    }
}