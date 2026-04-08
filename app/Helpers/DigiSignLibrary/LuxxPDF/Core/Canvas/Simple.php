<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: Simple.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * A class representing minimum functions to access a Canvas.
 *
 * 
 * 
 * 
 * @subpackage Canvas
 * 
 */
class LuxxPDF_Core_Canvas_Simple
{
    /**
     * The main dictionary of the canvas
     *
     * @var LuxxPDF_Core_Canvas_ContainerInterface
     */
    protected $_canvasContainer;

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Canvas_ContainerInterface $canvasContainer
     */
    public function __construct(LuxxPDF_Core_Canvas_ContainerInterface $canvasContainer)
    {
        $this->_canvasContainer = $canvasContainer;
    }

    /**
     * Release memory and cycled references.
     */
    public function cleanUp()
    {
        $this->_canvasContainer = null;
    }

    /**
     * Get the whole byte stream of the canvas.
     *
     * @see LuxxPDF_Core_Canvas_StreamProxyInterface::getStream()
     * @return string
     */
    public function getStream()
    {
        return $this->_canvasContainer->getStreamProxy()->getStream();
    }

    /**
     * Get the container of the canvas (origin object).
     *
     * @return LuxxPDF_Core_Canvas_ContainerInterface
     */
    public function getContainer()
    {
        return $this->_canvasContainer;
    }

    /**
     * Returns the resources dictionary or an entry of it.
     *
     * If no resource dictionary exists it is possible to automatically
     * create it and/or the desired entry.
     *
     * @param boolean $inherited Check for a resources dictionary in parent nodes
     * @param boolean $create Create dictionary/ies if they do not exists
     * @param string $entryKey The entries key (Font, XObject,...)
     * @return bool|LuxxPDF_Core_Type_AbstractType Returns the resources object or dictionary or false if none was found.
     */
    public function getResources($inherited = true, $create = false, $entryKey = null)
    {
        $mainDict = $this->_canvasContainer->getObject(true)->ensure(true);
        if ($mainDict instanceof LuxxPDF_Core_Type_Stream) {
            $mainDict = $mainDict->getValue();
        }

        $dict = $mainDict;

        while (
            false === ($resourcesExists = $dict->offsetExists('Resources'))
            && true === $inherited
        ) {
            if ($dict->offsetExists('Parent')) {
                $dict = $dict->getValue('Parent')->ensure(true);
            } else {
                break;
            }
        }

        if (false === $resourcesExists) {
            if (false === $create) {
                return false;
            }

            $dict = $mainDict;
            $dict->offsetSet('Resources', new LuxxPDF_Core_Type_Dictionary([
                new LuxxPDF_Core_Type_Dictionary_Entry(
                    new LuxxPDF_Core_Type_Name(LuxxPDF_Core_Resource::TYPE_PROC_SET, true),
                    new LuxxPDF_Core_Type_Array([
                        new LuxxPDF_Core_Type_Name('PDF', true),
                        new LuxxPDF_Core_Type_Name('Text', true),
                        new LuxxPDF_Core_Type_Name('ImageB', true),
                        new LuxxPDF_Core_Type_Name('ImageC', true),
                        new LuxxPDF_Core_Type_Name('ImageI', true)
                    ])
                )
            ]));
        }

        $resources = $dict->offsetGet('Resources')->ensure(true);

        // Get all resources
        if (null === $entryKey) {
            return $resources;
        }

        if (!$resources->offsetExists($entryKey)) {
            if (false === $create) {
                return false;
            }

            $resources->offsetSet($entryKey, new LuxxPDF_Core_Type_Dictionary());
        }

        return $resources->offsetGet($entryKey)->ensure();
    }
}