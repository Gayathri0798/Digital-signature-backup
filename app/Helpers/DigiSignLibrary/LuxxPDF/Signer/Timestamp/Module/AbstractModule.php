<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id: AbstractModule.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Abstract class representing a timestamp module
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
abstract class LuxxPDF_Signer_Timestamp_Module_AbstractModule
{
    /**
     * The message digest
     *
     * @var string
     */
    protected $_digest = LuxxPDF_Signer_Digest::SHA_256;

    /**
     * Set the digest algorithm to use.
     *
     * @see LuxxPDF_Signer_Digest
     * @param string $digest Possible values are defined in {@link LuxxPDF_Signer_Digest}
     */
    public function setDigest($digest)
    {
        $this->_digest = $digest;
    }

    /**
     * Get the digest algorithm.
     *
     * @return string
     */
    public function getDigest()
    {
        return $this->_digest;
    }

    /**
     * Get the hash that should be timestamped.
     *
     * @param string|LuxxPDF_Core_Reader_FilePath $data The hash of the main signature
     * @return string
     */
    protected function _getHash($data)
    {
        if ($data instanceof LuxxPDF_Core_Reader_FilePath) {
            return hash_file($this->getDigest(), $data->getPath(), true);
        }

        return hash($this->getDigest(), $data, true);
    }
}