<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Reader
 * 
 * @version    $Id: FilePath.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A simple class representing a file path.
 *
 * 
 * 
 * 
 * @subpackage Reader
 * 
 */
class LuxxPDF_Core_Reader_FilePath
{
    /**
     * The file path
     *
     * @var string
     */
    protected $_path;

    /**
     * The constructor
     *
     * @param string $path
     */
    public function __construct($path)
    {
        $this->setPath($path);
    }

    /**
     * Set the path.
     *
     * @param string $path
     */
    public function setPath($path)
    {
        $this->_path = (string)$path;
    }

    /**
     * Get the path.
     *
     * @return string
     */
    public function getPath()
    {
        return $this->_path;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->_path;
    }
}