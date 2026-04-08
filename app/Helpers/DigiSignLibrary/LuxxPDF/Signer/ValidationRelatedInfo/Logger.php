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
 * The standard logger implementation
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_ValidationRelatedInfo_Logger implements LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
{
    /**
     * The log entries.
     *
     * @var LuxxPDF_Signer_ValidationRelatedInfo_LogEntry[]
     */
    protected $_logs = [];

    /**
     * Current depth.
     *
     * @var int
     */
    protected $_depth = 0;

    /**
     * This increases the depth level which should be forward to new log entry instances.
     *
     * By a "depth" value it is possible to visualize the process in more detailed levels.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function increaseDepth()
    {
        $this->_depth++;
        return $this;
    }

    /**
     * This decreases the depth level which should be forward to new log entry instances.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function decreaseDepth()
    {
        $this->_depth--;
        return $this;
    }

    /**
     * Log a message.
     *
     * @param $message
     * @param array $context
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LoggerInterface
     */
    public function log($message, array $context = [])
    {
        $this->_logs[] = new LuxxPDF_Signer_ValidationRelatedInfo_LogEntry($message, $context, $this->_depth);
        return $this;
    }

    /**
     * Get all logs.
     *
     * @return LuxxPDF_Signer_ValidationRelatedInfo_LogEntry[]
     */
    public function getLogs()
    {
        return $this->_logs;
    }
}