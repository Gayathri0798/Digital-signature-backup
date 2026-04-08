<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Owner.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface representing an owner object which encapsulates other data.
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
interface LuxxPDF_Core_Type_Owner
extends SplObserver
{
    /**
     * Returns the owner document.
     *
     * Currently deactivated because of incompatibility with PHP 5.2
     *
     * @return LuxxPDF_Core_Document|null
     */
    //public function getOwnerPdfDocument();
}