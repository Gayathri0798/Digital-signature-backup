<?php
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage Writer
 * 
 * @version    $Id: AbstractWriter.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Abstract class for a writer object
 * 
 * 
 * 
 * 
 * @subpackage Writer
 * 
 */
abstract class LuxxPDF_Core_Writer_AbstractWriter
{
    /**
     * Status property
     * 
     * @var string
     */
    protected $_status = LuxxPDF_Core_Writer::INACTIVE;
    
    /**
     * Method which should/will be called when the writing process starts.
     */
    public function start()
    {
        $this->_status = LuxxPDF_Core_Writer::ACTIVE;
    }
    
    /**
     * Method which should/will be called when the writing process is finished.
     */
    public function finish()
    {
        $this->_status = LuxxPDF_Core_Writer::FINISHED;
    }
    
    /**
     * Get the current status of the writer object.
     * 
     * @return string
     */
    public function getStatus()
    {
        return $this->_status;
    }
    
    /**
     * Method which should/will be called when the document objects cleanUp() method is called.
     */
    public function cleanUp()
    {
        $this->_status = LuxxPDF_Core_Writer::CLEANED_UP;
    }
}