<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: OutputIntents.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * Class representing the output intents entry
 *
 * @see PDF 32000-1:2008 - 14.11.5 Output Intents
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Catalog_OutputIntents
{
    /**
     * The documents catalog instance
     *
     * @var LuxxPDF_Core_Document
     */
    protected $_catalog;

    /**
     * The output intents array
     *
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_array;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Document_Catalog $catalog
     */
    public function __construct(LuxxPDF_Core_Document_Catalog $catalog)
    {
        $this->_catalog = $catalog;
    }

    /**
     * Get the document instance.
     *
     * @return LuxxPDF_Core_Document
     */
    public function getDocument()
    {
        return $this->_catalog->getDocument();
    }

    /**
     * Release cycled references.
     */
    public function cleanUp()
    {
        $this->_array = null;
        $this->_catalog = null;
    }

    /**
     * Get and creates the OutputIntents array.
     *
     * @param boolean $create
     * @return boolean|LuxxPDF_Core_Type_Array
     * @throws LuxxPDF_Core_SecHandler_Exception
     */
    public function getArray($create = false)
    {
        if ($this->_array === null) {
            $catalog = $this->_catalog->getDictionary($create);
            if ($catalog === null || (!$catalog->offsetExists('OutputIntents') && $create === false)
            ) {
                return null;
            }

            if ($catalog->offsetExists('OutputIntents')) {
                $this->_array = $catalog->offsetGet('OutputIntents')->ensure();

            } else {
                $this->_array = new LuxxPDF_Core_Type_Array();

                $object = $this->getDocument()->createNewObject($this->_array);
                $catalog->offsetSet('OutputIntents', $object);
            }
        }

        return $this->_array;
    }

    /**
     * Get an array of available output intents.
     *
     * @return LuxxPDF_Core_OutputIntent[]
     */
    public function getOutputIntents()
    {
        $result = [];
        $array = $this->getArray();
        if ($array === null) {
            return $result;
        }

        foreach ($array AS $outputIntentDictionary) {
            $result[] = new LuxxPDF_Core_OutputIntent($outputIntentDictionary->ensure());
        }

        return $result;
    }

    /**
     * Add an output intent.
     *
     * @param LuxxPDF_Core_OutputIntent $outputIntent
     */
    public function addOutputIntent(LuxxPDF_Core_OutputIntent $outputIntent)
    {
        $array = $this->getArray(true);
        $array->push($outputIntent->getDictionary());
    }
}