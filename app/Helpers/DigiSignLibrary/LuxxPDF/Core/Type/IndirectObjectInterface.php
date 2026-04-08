<?php 
/**
 * 
 * 
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: IndirectObjectInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Interface indirect objects and object references
 * 
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
interface LuxxPDF_Core_Type_IndirectObjectInterface
{
    /**
     * Returns the initial object id.
     *
     * @return integer
     */
    public function getObjectId();
    
    /**
     * Returns the initial generation number.
     *
     * @return integer
     */
    public function getGen();
    
    /**
     * Get the Object Identifier.
     *
     * This identifier has nothing to do with the object numbers
     * of a PDF document. They will be used to map an object to
     * document related object numbers.
     *
     * @return string
     */
    public function getObjectIdent();
    
    /**
     * Returns the owner document.
     *
     * @return LuxxPDF_Core_Document
     */
    public function getOwnerPdfDocument();

    /**
     * Ensures the access to the value.
     *
     * @param boolean $forceObservation
     * @return LuxxPDF_Core_Type_AbstractType
     */
    public function ensure($forceObservation = null);
}