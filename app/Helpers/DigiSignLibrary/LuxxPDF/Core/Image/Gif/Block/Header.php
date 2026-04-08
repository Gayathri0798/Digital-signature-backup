<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id$
 */

/**
 * Class representing a header inside of a GIF.
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Gif_Block_Header extends LuxxPDF_Core_Image_Gif_Block_AbstractBlock
{
    /**
     * The GIF signature.
     *
     * @var string
     */
    public $signature;

    /**
     * The GIF version.
     *
     * @var string
     */
    public $version;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     * @throws LuxxPDF_Core_Image_Exception
     */
    public function __construct(LuxxPDF_Core_Reader_Binary $reader)
    {
        $pos = 0;
        do {
            $this->signature = $reader->readBytes(3, $pos++);
        } while ($this->signature !== 'GIF' && $this->signature !== false);

        if ($this->signature === false) {
            throw new LuxxPDF_Core_Image_Exception('No GIF header found.');
        }

        $this->version = $reader->readBytes(3);
        if ($this->version !== '89a' && $this->version !== '87a') {
            throw new LuxxPDF_Core_Image_Exception(sprintf('Unsupported GIF version (%s).', $this->version));
        }
    }
}