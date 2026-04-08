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
 * Class used for reading GIF images.
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Gif_Reader
{
    /**
     * The GIF header.
     *
     * @var LuxxPDF_Core_Image_Gif_Block_Header
     */
    public $head;

    /**
     * The screen descriptor.
     *
     * @var LuxxPDF_Core_Image_Gif_Block_LogicalScreenDescriptor
     */
    public $screenDescriptor;

    /**
     * All blocks that where stored in this image.
     *
     * @var array
     */
    protected $_blocks = [];

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Reader_Binary $reader
     * @throws LuxxPDF_Core_Image_Exception
     */
    public function __construct(LuxxPDF_Core_Reader_Binary $reader)
    {
        try {
            $this->head = new LuxxPDF_Core_Image_Gif_Block_Header($reader);
            $this->screenDescriptor = new LuxxPDF_Core_Image_Gif_Block_LogicalScreenDescriptor($reader);

            do {
                $this->_blocks[] = $block = LuxxPDF_Core_Image_Gif_Block_AbstractBlock::createExtensionOrImageDescriptor($reader);
            } while (!is_bool($block));

            if ($block === false) {
                throw new LuxxPDF_Core_Image_Exception('Cannot find trailer block in GIF data.');
            }

            array_pop($this->_blocks);
        } catch (Exception $e) {
            throw new LuxxPDF_Core_Image_Exception('Cannot read data from GIF.', 0, $e);
        }
    }

    /**
     * Parses the data and returns resolved frames.
     *
     * @return LuxxPDF_Core_Image_Gif_Frame[]
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function createFrames()
    {
        $frames = [];
        $transparentIndices = [];

        $currentDisposalMethod = null;

        $delayTime = 0;

        foreach ($this->_blocks as $block) {
            if ($block instanceof LuxxPDF_Core_Image_Gif_Block_Extension_GraphicControl) {
                if ($block->transparentColorFlag) {
                    $transparentIndices[] = $block->transparentColorIndex;
                }

                if ($block->disposalMethodFlag !== 0) {
                    $currentDisposalMethod = $block->disposalMethodFlag;
                }

                $delayTime += $block->delayTime;

                continue;
            }

            if ($block instanceof LuxxPDF_Core_Image_Gif_Block_ImageDescriptor) {
                if (count($frames) !== 0) {
                    end($frames);
                    switch ($currentDisposalMethod) {
                        case null:
                        case 1:
                            // just draw on top of the old one.
                            end($frames);
                            $previousFrame = current($frames);
                            break;
                        case 2:
                            $previousFrame = null;
                            // reset to background color.
                            break;
                        case 3:
                            // restore the state to before the image was drawn.
                            end($frames);
                            $previousFrame = prev($frames);
                            break;
                        default:
                            throw new LuxxPDF_Exception_NotImplemented('Unknown disposal method.');
                    }
                } else {
                    $previousFrame = null;
                }

                $frames[] = new LuxxPDF_Core_Image_Gif_Frame($this, $block, $transparentIndices, $previousFrame, $delayTime);
                $delayTime = 0;
                $transparentIndices = [];
                continue;
            }
        }

        return $frames;
    }
}