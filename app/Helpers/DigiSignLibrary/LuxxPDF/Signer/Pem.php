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
 * Helper class for en- and decoding of PEM encoded data.
 *
 * 
 * 
 * @package    LuxxPDF_Signer
 * 
 */
class LuxxPDF_Signer_Pem
{
    /**
     * Encodes data to PEM.
     *
     * @param string $data
     * @param string $label
     * @return string
     */
    public static function encode($data, $label)
    {
        return '-----BEGIN ' . $label . "-----\n"
            . trim(chunk_split(base64_encode($data), 64, "\n")) . "\n"
            . '-----END ' . $label . "-----\n";
    }

    /**
     * Decode PEM encoded data.
     *
     * @param string $data
     * @param null $label The matched label.
     * @return string
     */
    public static function decode($data, &$label = null)
    {
        $found = preg_match(
            '/(-----BEGIN ([^\-]*)-----)([^-]*)(-----END (\2)-----)/',
            $data,
            $matches
        );

        if ($found) {
            $content = base64_decode(preg_replace('~\s~', '', $matches[3]), true);
            if ($content) {
                $label = $matches[2];
                return $content;
            }
        }

        throw new InvalidArgumentException('Given data is not PEM encoded.');
    }

    /**
     * Extracts all PEM encoded strings from a bundle.
     *
     * @param string $bundle
     * @return string[]
     */
    public static function extract($bundle)
    {
        $found = preg_match_all(
            '/(-----BEGIN ([^\-]*)-----)([^-]*)(-----END (\2)-----)/',
            $bundle,
            $matches
        );

        if ($found) {
            return $matches[0];
        }

        return [];
    }

    /**
     * Extracts all PEM encoded strings from a file.
     *
     * @param string $bundlePath
     * @return string[]
     */
    public static function extractFromFile($bundlePath)
    {
        return self::extract(file_get_contents($bundlePath));
    }
}