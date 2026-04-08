<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 * @version    $Id: DataStructureInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface for data structure classes
 *
 * 
 * 
 * 
 * @subpackage DataStructure
 * 
 */
interface LuxxPDF_Core_DataStructure_DataStructureInterface
{
    /**
     * Get the PDF value object.
     *
     * @return LuxxPDF_Core_Type_AbstractType
     */
    public function getValue();

    /**
     * Get the data as a PHP value.
     *
     * @return mixed
     */
    public function toPhp();
}