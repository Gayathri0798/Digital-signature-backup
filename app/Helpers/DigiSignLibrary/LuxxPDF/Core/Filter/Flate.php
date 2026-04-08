<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 * @version    $Id: Flate.php 1421 2020-02-12 11:41:10Z  $
 */

/**
 * Class for handling zlib/deflate compression
 *
 * 
 * 
 * 
 * @subpackage Filter
 * 
 */
class LuxxPDF_Core_Filter_Flate extends LuxxPDF_Core_Filter_Predictor
{
    /**
     * Checks whether the zlib extension is loaded.
     *
     * Used for testing purpose.
     *
     * @return boolean
     * @internal
     */
    protected function _extensionLoaded()
    {
        return extension_loaded('zlib');
    }

    /**
     * Decodes a flate compressed string.
     *
     * @param string $data The input string
     * @return string
     * @throws LuxxPDF_Core_Filter_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function decode($data)
    {
        // TODO: better error handling (error_get_last())
        if ($this->_extensionLoaded()) {
            $oData = $data;
            $data = @((strlen($data) > 0) ? gzuncompress($data) : '');
            if ($data === false) {
                // let's try if the checksum is CRC32
                $fh = fopen('php://temp', 'w+b');
                fwrite($fh, "\x1f\x8b\x08\x00\x00\x00\x00\x00" . $oData);
                stream_filter_append($fh, 'zlib.inflate', STREAM_FILTER_READ, ['window' => 30]);
                fseek($fh, 0);
                $data = stream_get_contents($fh);
                fclose($fh);

                /* PHP >= 7: Info: This methods seem to handle both checksum formats (Adler32 and CRC32)
                $infl = inflate_init(ZLIB_ENCODING_DEFLATE);
                $data = inflate_add($infl, $oData);
                unset($infl);
                */

                if ($data) {
                    return parent::decode($data);
                }

                // Try this fallback
                $tries = 0;

                $oDataLen = strlen($oData);
                while ($tries < 6 && ($data === false || (strlen($data) < (strlen($oDataLen) - $tries - 1)))) {
                    $data = @(gzinflate(substr($oData, $tries)));
                    $tries++;
                }

                // let's use this fallback only if the $data is longer than the original data
                if (strlen($data) > ($oDataLen - $tries - 1)) {
                    return $data;
                }

                throw new LuxxPDF_Core_Filter_Exception(
                    'Error while decompressing stream.',
                    LuxxPDF_Core_Filter_Exception::DECOMPRESS_ERROR
                );

            }
        } else {
            throw new LuxxPDF_Core_Filter_Exception(
                'To handle FlateDecode filter, enable zlib support in PHP.',
                LuxxPDF_Core_Filter_Exception::NO_ZLIB
            );
        }

        return parent::decode($data);
    }

    /**
     * Encodes a string with flate compression.
     *
     * @param string $data The input string
     * @return string
     * @throws LuxxPDF_Core_Filter_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function encode($data)
    {
        $data = parent::encode($data);

        if ($this->_extensionLoaded()) {
            $data = gzcompress($data);
        } else {
            throw new LuxxPDF_Core_Filter_Exception(
                'To handle FlateDecode filter, enable zlib support in PHP.',
                LuxxPDF_Core_Filter_Exception::NO_ZLIB
            );
        }

        return $data;
    }
}