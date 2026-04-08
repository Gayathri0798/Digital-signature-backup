<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 * @version    $Id: RunLength.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class for handling run-length compression
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 */
class LuxxPDF_Core_Filter_RunLength implements LuxxPDF_Core_Filter_FilterInterface
{

    /**
     * Decodes run-length compressed string.
     *
     * @param string $data
     * @return string
     * @throws LuxxPDF_Core_Filter_Exception
     */
    public function decode($data)
    {
        $out = '';
        $length = strlen($data);
        $pos = 0;
        while ($pos < $length) {
            $byte = ord($data[$pos]);
            if ($byte == 128) {
                break;
            } elseif ($byte <= 127 && $byte >= 0) {
                if (($pos + $byte + 2) > $length) {
                    throw new LuxxPDF_Core_Filter_Exception(
                        'Not enough data in run-length encoded string.',
                        LuxxPDF_Core_Filter_Exception::ILLEGAL_LENGTH
                    );
                }
                $out .= substr($data, $pos + 1, $byte + 1);
                $pos += ($byte + 2);
            } elseif ($byte <= 255 && $byte >=  129) {
                if ($pos + 1 >= $length ) {
                    throw new LuxxPDF_Core_Filter_Exception(
                        'Not enough data in run-length encoded string.',
                        LuxxPDF_Core_Filter_Exception::ILLEGAL_LENGTH
                    );
                }
                $out .= str_repeat($data[$pos + 1], 257 - $byte);
                $pos += 2;
            }
        }

        return $out;
    }

    /**
     * Encodes a string with run-length compression.
     *
     * @param string $data
     * @return string
     */
    public function encode($data)
    {
        $out = '';
        $length = strlen($data);
        $buffer = '';
        $bufferLength = 0;

        for ($i = 0; $i < $length; $i++) {
            $currentByte = $data[$i];
            if ($i < ($length - 2)) {
                if ($currentByte === $data[$i + 1] && $data[$i + 1] === $data[$i + 2]) {
                    if ($bufferLength > 0) {
                        $out .= chr($bufferLength - 1) . $buffer;
                        $buffer = '';
                        $bufferLength = 0;
                    }
                    $start = $i;
                    $i += 2;
                    while ($i < $length && $data[$i] === $currentByte && ($i - $start) < 128) {
                        $i++;
                    }
                    $i--;
                    $out .= chr((256 - ($i - $start))) . $currentByte;
                } else {
                    $buffer .= $currentByte;
                    $bufferLength++;
                }
            } else {
                $buffer .= $currentByte;
                $bufferLength++;
            }

            if ($bufferLength >= 128) {
                $out .= chr($bufferLength - 1) . $buffer;
                $bufferLength = 0;
                $buffer = '';
            }
        }

        if ($bufferLength > 0) {
            $out .= chr($bufferLength - 1) . $buffer;
        }

        return ($out . chr(128));
    }
}