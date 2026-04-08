<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 * @version    $Id: AsciiHex.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class for handling ASCII hexadecimal data
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 */
class LuxxPDF_Core_Filter_AsciiHex implements LuxxPDF_Core_Filter_FilterInterface
{
    /**
     * Converts an ASCII hexadecimal encoded string into it's binary representation.
     *
     * @see LuxxPDF_Core_Filter_FilterInterface::decode()
     * @param string $data The input string
     * @return string
     */
    public function decode($data)
    {
        $data = preg_replace('/[^0-9A-Fa-f]/', '', rtrim($data, '>'));
        if ((strlen($data) % 2) === 1) {
            $data .= '0';
        }

        return pack('H*', $data);
    }

    /**
     * Converts a string into ASCII hexadecimal representation.
     *
     * @see LuxxPDF_Core_Filter_FilterInterface::encode()
     * @param string $data The input string
     * @param boolean $leaveEOD
     * @return string
     */
    public function encode($data, $leaveEOD = false)
    {
        $t = unpack('H*', $data);
        return current($t)
            . ($leaveEOD ? '' : '>');
    }
}