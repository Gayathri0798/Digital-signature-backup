<?php
/**
 * This file is part of the LuxxPDF-Signer Component
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 * @version    $Id$
 */

use LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface as LoggerInterface;

/**
 * Interface for information resolvers.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_InformationResolver_ResolverInterface
{
    /**
     * Set a logger instance.
     *
     * @param LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface $logger
     */
    public function setLogger(LoggerInterface $logger);

    /**
     * Checks wheter the resolver can resolve the given URI.
     *
     * @param string $uri
     * @return boolean
     */
    public function accepts($uri);

    /**
     * Resolve the given URI.
     *
     * @param string $uri
     * @return array An array where index 0 is the content-type and 1 is the content itself.
     */
    public function resolve($uri);
}
