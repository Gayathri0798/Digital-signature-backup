<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: AdditionalActions.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a widget annotations additional-actions dictionary
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_Widget_AdditionalActions
extends LuxxPDF_Core_Document_Page_Annotation_AdditionalActions
{
    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Document_Page_Annotation_Widget $annotation
     */
    public function __construct(LuxxPDF_Core_Document_Page_Annotation_Widget $annotation)
    {
        parent::__construct($annotation);
    }

    /**
     * Get the action that shall be performed when the annotation receives the input focus.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getFocus()
    {
        return $this->_getAction('Fo');
    }

    /**
     * Set the action that shall be performed when the annotation receives the input focus.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_Widget_AdditionalActions
     */
    public function setFocus(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('Fo', $action);

        return $this;
    }

    /**
     * Get the action that shall be performed when the annotation loses the input focus.
     *
     * @return null|LuxxPDF_Core_Document_Action
     */
    public function getBlur()
    {
        return $this->_getAction('Bl');
    }

    /**
     * Set the action that shall be performed when the annotation loses the input focus.
     *
     * @param LuxxPDF_Core_Document_Action $action
     * @return LuxxPDF_Core_Document_Page_Annotation_Widget_AdditionalActions
     */
    public function setBlur(LuxxPDF_Core_Document_Action $action)
    {
        $this->_setAction('Bl', $action);

        return $this;
    }
}