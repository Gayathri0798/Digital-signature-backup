<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: DigestInterface.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * The interface for modules that supports different digest algorithms
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_DigestInterface
{
    /**
     * Set the digest algorithm.
     *
     * @param $digest
     */
    public function setDigest($digest);

    /**
     * Get the digest algorithm.
     *
     * @return string
     */
    public function getDigest();
}