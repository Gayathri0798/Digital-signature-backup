<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: PageMode.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * A class holding page mode properties
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @see LuxxPDF_Core_Document::setPageLayout()
 */
class LuxxPDF_Core_Document_PageMode
{
    /**
     * Constant for page mode value
     *
     * Neither document outline nor thumbnail images visible
     *
     * @var string
     */
    const USE_NONE = 'UseNone';

    /**
     * Constant for page mode value
     *
     * Document outline visible
     *
     * @var string
     */
    const USE_OUTLINES = 'UseOutlines';

    /**
     * Constant for page mode value
     *
     * Thumbnail images visible
     *
     * @var string
     */
    const USE_THUMBS = 'UseThumbs';

    /**
     * Constant for page mode value
     *
     * Full-screen mode, with no menu bar, window controls, or any other window visible
     *
     * @var string
     */
    const FULL_SCREEN = 'FullScreen';

    /**
     * Constant for page mode value
     *
     * (PDF 1.5) Optional content group panel visible
     *
     * @var string
     */
    const USE_OC = 'UseOC';

    /**
     * Constant for page mode value
     *
     * (PDF 1.6) Attachments panel visible
     *
     * @var string
     */
    const USE_ATTACHMENTS = 'UseAttachments';
}