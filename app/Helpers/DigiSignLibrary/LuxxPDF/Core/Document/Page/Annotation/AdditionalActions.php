<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: AdditionalActions.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing an annotations additional-actions dictionary
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
{
    /**
     * The annotation instance
     *
     * @var LuxxPDF_Core_Document_Page_Annotation
     */
    protected $_annotation;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Document_Page_Annotation $annotation
     */
    public function __construct(LuxxPDF_Core_Document_Page_Annotation $annotation)
    {
        $this->_annotation = $annotation;
    }

    /**
     * Release memory/cycled references.
     */
    public function cleanUp()
    {
        $this->_annotation = null;
    }

    /**
     * Get the additional actions dictionary.
     *
     * @param bool $create Pass true to automatically create the dictionary
     * @return null|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary($create = false)
    {
        $dictionary = $this->_annotation->getDictionary();
        if (null === $dictionary) {
            return null;
        }

        if (!$dictionary->offsetExists('AA')) {
            if (false === $create) {
                return null;
            }

            $dictionary->offsetSet('AA', new LuxxPDF_Core_Type_Dictionary());
        }

        return $dictionary->offsetGet('AA')->ensure(true);
    }

    /**
     * Get the action that shall be performed when the cursor enters the annotation’s active area.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getCursorEnter()
    {
        return $this->_getAction('E');
    }

    /**
     * Set the action that shall be performed when the cursor enters the annotation’s active area.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setCursorEnter(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('E', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the cursor exits the annotation’s active area.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getCursorExit()
    {
        return $this->_getAction('X');
    }

    /**
     * Set the action that shall be performed when the cursor exits the annotation’s active area.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setCursorExit(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('X', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the mouse button is pressed inside the annotation’s active area.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getMouseDown()
    {
        return $this->_getAction('D');
    }

    /**
     * Set the action that shall be performed when the mouse button is pressed inside the annotation’s active area.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setMouseDown(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('D', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the mouse button is released inside the annotation’s active area.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getMouseUp()
    {
        return $this->_getAction('U');
    }

    /**
     * Set the action that shall be performed when the mouse button is released inside the annotation’s active area.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setMouseUp(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('U', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the page containing the annotation is opened.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getPageOpen()
    {
        return $this->_getAction('PO');
    }

    /**
     * Set the action that shall be performed when the page containing the annotation is opened.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setPageOpen(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('PO', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the page containing the annotation is closed.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getPageClose()
    {
        return $this->_getAction('PC');
    }

    /**
     * Set the action that shall be performed when the page containing the annotation is closed.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setPageClose(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('PC', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the page containing the annotation becomes visible.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getPageVisible()
    {
        return $this->_getAction('PV');
    }

    /**
     * Set the action that shall be performed when the page containing the annotation becomes visible.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setPageVisiable(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('PV', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the page containing the annotation is no longer visible in the
     * conforming reader’s user interface.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getPageInvisible()
    {
        return $this->_getAction('PI');
    }

    /**
     * Set the action that shall be performed when the page containing the annotation is no longer visible in the
     * conforming reader’s user interface.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
     */
    public function setPageInvisiable(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('PI', $action);

        return $this;
    }

    /**
     * Get the action.
     *
     * @param string $name
     * @param boolean $instance
     * @return null|LuxxPDF_Core_Document_Action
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
            return LuxxPDF_Core_Document_Action::byObjectOrDictionary($action);
        } else {
            return $action;
        }
    }

    /**
     * Set the action.
     *
     * @param string $name
     * @param LuxxPDF_Core_Document_Action $action
     */
    protected function _setAction($name, LuxxPDF_Core_Document_Action $action = null)
    {
        if (null !== $action) {
            $dictionary = $this->getDictionary(true);
            $dictionary->offsetSet($name, $action->getPdfValue());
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