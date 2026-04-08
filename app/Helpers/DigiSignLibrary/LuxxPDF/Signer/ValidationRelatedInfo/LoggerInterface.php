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

/**
 * Interface for the logger
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
interface LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
{
    /**
     * This increases the depth level which should be forward to new log entry instances.
     *
     * By a "depth" value it is possible to visualize the process in more detailed levels.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function increaseDepth();

    /**
     * This decreases the depth level which should be forward to new log entry instances.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function decreaseDepth();

    /**
     * Log a message.
     *
     * @param $message
     * @param array $context
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function log($message, array $context = []);
}