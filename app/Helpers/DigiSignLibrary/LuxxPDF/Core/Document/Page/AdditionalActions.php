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
 * Class representing a pages additional-actions dictionary
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_AdditionalActions
{
    /**
     * The catalog instance
     *
     * @var LuxxPDF_Core_Document_Page
     */
    protected $_page;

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
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        $this->_page = null;
    }

    /**
     * Get the additional actions dictionary.
     *
     * @param bool $create Pass true to automatically create the dictionary
     * @return null|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary($create = false)
    {
        $pageDictionary = $this->_page->getPageObject(true)->ensure();
        if (null === $pageDictionary) {
            return null;
        }

        if (!$pageDictionary->offsetExists('AA')) {
            if (false === $create) {
                return null;
            }

            $pageDictionary->offsetSet('AA', new LuxxPDF_Core_Type_Dictionary());
        }

        return $pageDictionary->offsetGet('AA')->ensure(true);
    }

    /**
     * Get the action that shall be performed when the page is opened.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getOpen()
    {
        return $this->_getAction('O');
    }

    /**
     * Set the action that shall be performed when the page is opened.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_AdditionalActions Returns the {@link LuxxPDF_Core_Document_Page_AdditionalActions}
     *                                                      object for method chaining.
     */
    public function setOpen(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('O', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the page is closed.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getClose()
    {
        return $this->_getAction('C');
    }

    /**
     * Set the action that shall be performed when the page is closed.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_AdditionalActions Returns the {@link LuxxPDF_Core_Document_Page_AdditionalActions}
     *                                                      object for method chaining.
     */
    public function setClose(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('C', $action);

        return $this;
    }

    /**
     * Get the action.
     *
     * @param string $name
     * @return null|LuxxPDF_Core_Document_Action
     */
    protected function _getAction($name)
    {
        $dictionary = $this->getDictionary();
        if (null === $dictionary) {
            return null;
        }


        $action = LuxxPDF_Core_Type_Dictionary_Helper::getValue($dictionary, $name);
        if (null === $action) {
            return null;
        }

        return LuxxPDF_Core_Document_Action::byObjectOrDictionary($action);
    }

    /**
     * Set the action.
     *
     * @param string $name
     * @param LuxxPDF_Core_Document_Action $action
     */
    protected function _setAction($name, LuxxPDF_Core_Document_Action $action)
    {
        $dictionary = $this->getDictionary(true);
        $dictionary->offsetSet($name, $action->getPdfValue());
    }
}