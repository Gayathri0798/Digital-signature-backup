<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Resource.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface for PDF resources
 *
 * 
 * 
 * 
 * 
 */
interface LuxxPDF_Core_Resource
{
    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_FONT = 'Font';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_X_OBJECT = 'XObject';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_EXT_G_STATE = 'ExtGState';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_COLOR_SPACE = 'ColorSpace';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_PATTERN = 'Pattern';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_SHADING = 'Shading';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_PROPERTIES = 'Properties';

    /**
     * Type constant
     *
     * @var string
     */
    const TYPE_PROC_SET = 'ProcSet';

    /**
     * Get the indirect object of this resource.
     *
     * @param LuxxPDF_Core_Document|null $document
     * @return LuxxPDF_Core_Type_IndirectObject
     */
    public function getIndirectObject(LuxxPDF_Core_Document $document = null);
    
    /**
     * Get the resource type of an implementation.
     * 
     * @return string
     */
    public function getResourceType();    
}