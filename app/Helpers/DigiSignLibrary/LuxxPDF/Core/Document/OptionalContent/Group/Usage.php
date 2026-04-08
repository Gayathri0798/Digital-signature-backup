<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Usage.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * A helper class for an optional content group object to manage the usage dictionary
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_OptionalContent_Group_Usage
{
    /**
     * The optional content group object
     * 
     * @var LuxxPDF_Core_Document_OptionalContent_Group
     */
    protected $_group;
    
    /**
     * The constructor .
     * 
     * @param LuxxPDF_Core_Document_OptionalContent_Group $group
     */
    public function __construct(LuxxPDF_Core_Document_OptionalContent_Group $group)
    {
        $this->_group = $group;
    }
    
    /**
     * Release resources / cycled references.
     */
    public function cleanUp()
    {
        $this->_group = null;
    }
    
    /**
     * Gets and/or creates the usage dictionary.
     *
     * Method is normally only used internally.
     *
     * @param boolean $create
     * @return null|LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary($create = false)
    {
        $dictionary = $this->_group->getDictionary();
        $exists = $dictionary->offsetExists('Usage');
        if (!$exists && $create === false) {
            return null;
        }
    
        if (!$exists) {
            $dictionary->offsetSet('Usage', new LuxxPDF_Core_Type_Dictionary());
        }
    
        return $dictionary->offsetGet('Usage')->ensure();
    }
    
    /**
     * Set the print state.
     * 
     * @param string|false $state
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function setPrintState($state = LuxxPDF_Core_Document_Catalog_OptionalContent::STATE_ON)
    {
        $this->_setState('Print', $state);
    }
    
    /**
     * Get the print state.
     *
     * @return string|null
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function getPrintState()
    {
        return $this->_getState('Print');
    }
    
    /**
     * Set the view state.
     *
     * @param string|false $state
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function setViewState($state = LuxxPDF_Core_Document_Catalog_OptionalContent::STATE_ON)
    {
        $this->_setState('View', $state);
    }
    
    /**
     * Get the view state.
     *
     * @return string|null
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function getViewState()
    {
        return $this->_getState('View');
    }
    
    /**
     * Set the export state.
     *
     * @param string|false $state
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function setExportState($state = LuxxPDF_Core_Document_Catalog_OptionalContent::STATE_ON)
    {
        $this->_setState('Export', $state);
    }
    
    /**
     * Get the export state.
     *
     * @return string|null
     * @see PDF 32000-1:2008 - 8.11.4.4 Usage and Usage Application Dictionaries
     */
    public function getExportState()
    {
        return $this->_getState('Export');
    }
    
    /**
     * Set a state by name.
     * 
     * @param string $name
     * @param string $state
     */
    protected function _setState($name, $state)
    {
        $usageDict = $this->getDictionary(true);
        if ($state === false) {
            $usageDict->offsetUnset($name);
            return;
        }
        
        if (!$usageDict->offsetExists($name)) {
            $usageDict->offsetSet($name, new LuxxPDF_Core_Type_Dictionary());
        }
        
        $dict = $usageDict->offsetGet($name)->ensure();
        $dict->offsetSet($name . 'State', new LuxxPDF_Core_Type_Name($state));
    }
    
    /**
     * Get a state by name.
     *
     * @param string $name
     * @return string
     */
    protected function _getState($name)
    {
        $usageDict = $this->getDictionary();
        if (null === $usageDict ||
            !$usageDict->offsetExists($name)
        ) {
            return null;
        }
    
        $dict = $usageDict->offsetGet($name)->ensure();
        if (!$dict->offsetExists($name . 'State')) {
            return null;
        }
    
        return $dict->offsetGet($name . 'State')->ensure()->getValue();
    }
}