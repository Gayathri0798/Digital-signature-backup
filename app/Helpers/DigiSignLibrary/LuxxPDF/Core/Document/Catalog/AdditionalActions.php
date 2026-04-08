<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: AdditionalActions.php 1444 2020-03-17 20:17:45Z  $
 */

/**
 * Class representing the document catalog’s additional-actions dictionary
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Catalog_AdditionalActions
{
    /**
     * The catalog instance
     *
     * @var LuxxPDF_Core_Document_Catalog
     */
    protected $_catalog;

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
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        $this->_catalog = null;
    }

    /**
     * Get the additional actions dictionary.
     *
     * @param bool $create Pass true to automatically create the dictionary
     * @return null|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary($create = false)
    {
        $catalogDictionary = $this->_catalog->getDictionary($create);
        if (null === $catalogDictionary) {
            return null;
        }

        if (!$catalogDictionary->offsetExists('AA')) {
            if (false === $create) {
                return null;
            }

            $object = $this->getDocument()->createNewObject(new LuxxPDF_Core_Type_Dictionary());
            $catalogDictionary->offsetSet('AA', $object);
        }

        return $catalogDictionary->offsetGet('AA')->ensure(true);
    }

    /**
     * Get the JavaScript action that shall be performed before closing the document.
     *
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    public function getWillClose()
    {
        return $this->_getAction('WC');
    }

    /**
     * Set the JavaScript action that shall be performed before closing the document.
     *
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     * @return LuxxPDF_Core_Document_Catalog_AdditionalActions Returns the
     *                                                         {@link LuxxPDF_Core_Document_Catalog_AdditionalActions}
     *                                                         object for method chaining.
     */
    public function setWillClose($javaScriptAction)
    {
        $this->_setAction('WC', $javaScriptAction);

        return $this;
    }

    /**
     * Get the JavaScript action that shall be performed before saving the document.
     *
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    public function getWillSave()
    {
        return $this->_getAction('WS');
    }

    /**
     * Set the JavaScript action that shall be performed before saving the document.
     *
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     * @return LuxxPDF_Core_Document_Catalog_AdditionalActions Returns the
     *                                                         {@link LuxxPDF_Core_Document_Catalog_AdditionalActions}
     *                                                         object for method chaining.
     */
    public function setWillSave($javaScriptAction)
    {
        $this->_setAction('WS', $javaScriptAction);

        return $this;
    }

    /**
     * Get the JavaScript action that shall be performed after saving the document.
     *
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    public function getDidSave()
    {
        return $this->_getAction('DS');
    }

    /**
     * Set the JavaScript action that shall be performed after saving the document.
     *
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     * @return LuxxPDF_Core_Document_Catalog_AdditionalActions Returns the
     *                                                         {@link LuxxPDF_Core_Document_Catalog_AdditionalActions}
     *                                                         object for method chaining.
     */
    public function setDidSave($javaScriptAction)
    {
        $this->_setAction('DS', $javaScriptAction);

        return $this;
    }

    /**
     * Get the JavaScript action that shall be performed before printing the document.
     *
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    public function getWillPrint()
    {
        return $this->_getAction('WP');
    }

    /**
     * Set the JavaScript action that shall be performed before printing the document.
     *
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     * @return LuxxPDF_Core_Document_Catalog_AdditionalActions Returns the
     *                                                         {@link LuxxPDF_Core_Document_Catalog_AdditionalActions}
     *                                                         object for method chaining.
     */
    public function setWillPrint($javaScriptAction)
    {
        $this->_setAction('WP', $javaScriptAction);

        return $this;
    }

    /**
     * Get the JavaScript action that shall be performed after printing the document.
     *
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    public function getDidPrint()
    {
        return $this->_getAction('DP');
    }

    /**
     * Set the JavaScript action that shall be performed after printing the document.
     *
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     * @return LuxxPDF_Core_Document_Catalog_AdditionalActions Returns the
     *                                                         {@link LuxxPDF_Core_Document_Catalog_AdditionalActions}
     *                                                         object for method chaining.
     */
    public function setDidPrint($javaScriptAction)
    {
        $this->_setAction('DP', $javaScriptAction);

        return $this;
    }

    /**
     * Get the action.
     *
     * @param string $name
     * @param boolean $instance
     * @return null|LuxxPDF_Core_Document_Action_JavaScript
     */
    protected function _getAction($name, $instance = true)
    {
        $dictionary = $this->getDictionary();
        if (null === $dictionary) {
            return null;
        }

        $action = LuxxPDF_Core_Type_Dictionary_Helper::getValue($dictionary, $name);
        if (null === $action) {
            return null;
        }

        if ($instance) {
            return new LuxxPDF_Core_Document_Action_JavaScript($action);
        } else {
            return $action;
        }
    }

    /**
     * Set the action.
     *
     * @param string $name
     * @param string|LuxxPDF_Core_Document_Action_JavaScript|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $javaScriptAction
     */
    protected function _setAction($name, $javaScriptAction)
    {
        if ($javaScriptAction !== null) {
            if (!($javaScriptAction instanceof LuxxPDF_Core_Document_Action_JavaScript)) {
                $javaScriptAction = new LuxxPDF_Core_Document_Action_JavaScript($javaScriptAction);
            }

            $dictionary = $this->getDictionary(true);
            $dictionary->offsetSet($name, $javaScriptAction->getIndirectObject($this->getDocument()));
        } else {
            $action = $this->_getAction($name, false);
            if (null === $action) {
                return;
            }

            $dictionary = $this->getDictionary();
            $dictionary->offsetUnset($name);
        }
    }
}