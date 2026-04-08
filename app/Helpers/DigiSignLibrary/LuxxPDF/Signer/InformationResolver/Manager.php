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
 * Manager for information resolver instances.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_InformationResolver_Manager
{
    /**
     * All resolvers.
     *
     * @var LuxxPDF_Signer_InformationResolver_ResolverInterface[]
     */
    protected $_resolvers;

    /**
     * A logger instance.
     *
     * @var LoggerInterface
     */
    protected $_logger;

    /**
     * Set a logger instance.
     *
     * @param LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface $logger
     */
    public function setLogger(LoggerInterface $logger)
    {
        $this->_logger = $logger;
    }

    /**
     * Get the logger instance.
     *
     * If no logger instance was passed before a new instance of {@link LuxxPDF_Signer_ValidationRelatedInfo_Logger} is
     * returned.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function getLogger()
    {
        if ($this->_logger === null) {
            $this->_logger = new LuxxPDF_Signer_ValidationRelatedInfo_Logger();
        }

        return $this->_logger;
    }

    /**
     * Add a resolver instance.
     *
     * @param LuxxPDF_Signer_InformationResolver_ResolverInterface $resolver
     */
    public function addResolver(LuxxPDF_Signer_InformationResolver_ResolverInterface $resolver)
    {
        $this->_resolvers[] = $resolver;
    }

    /**
     * Resolve the given URI by the first accepting resolver instance.
     *
     * @param string $uri
     * @return array An array where index 0 is the content-type and 1 is the content itself.
     * @throws LuxxPDF_Signer_InformationResolver_NoResolverFoundException
     */
    public function resolve($uri)
    {
        foreach ($this->_resolvers as $resolver) {
            $resolver->setLogger($this->getLogger());
            if ($resolver->accepts($uri)) {
                return $resolver->resolve($uri);
            }
        }

        $this->getLogger()->log('No resolver found for URI "{uri}".', ['uri' => $uri]);

        throw new LuxxPDF_Signer_InformationResolver_NoResolverFoundException(
            sprintf('No resolver for URI "%s" found.', $uri)
        );
    }
}
