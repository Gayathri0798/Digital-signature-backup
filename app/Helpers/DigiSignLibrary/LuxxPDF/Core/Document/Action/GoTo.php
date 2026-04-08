<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: GoTo.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a Go-To action
 *
 * Go to a destination in the current document.
 * See PDF 32000-1:2008 - 12.6.4.2
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Action_GoTo extends LuxxPDF_Core_Document_Action
{
    /**
     * Create a Go-To Action dictionary.
     *
     * @param string|LuxxPDF_Core_Type_Array|LuxxPDF_Core_Type_Name|LuxxPDF_Core_Type_String|LuxxPDF_Core_Document_Destination $destination
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createActionDictionary($destination)
    {
        if (is_scalar($destination)) {
            $destination = new LuxxPDF_Core_Type_String($destination);
        } elseif ($destination instanceof LuxxPDF_Core_Document_Destination) {
            $destination = $destination->getDestinationArray();
        }

        if (!($destination instanceof LuxxPDF_Core_Type_Array) &&
            !($destination instanceof LuxxPDF_Core_Type_Name) &&
            !($destination instanceof LuxxPDF_Core_Type_StringValue)
        ) {
            throw new InvalidArgumentException('The $destination parameter has to be a PDF string, name or destination array.');
        }

        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('S', new LuxxPDF_Core_Type_Name('GoTo', true));
        $dictionary->offsetSet('D', $destination);

        return $dictionary;
    }

    /**
     * The constructor.
     *
     * @param bool|int|float|string|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface|LuxxPDF_Core_Document_Destination $objectOrDictionary
     * @throws InvalidArgumentException
     */
    public function __construct($objectOrDictionary)
    {
        $dictionary = $objectOrDictionary instanceof LuxxPDF_Core_Type_AbstractType
            ? $objectOrDictionary->ensure(true)
            : $objectOrDictionary;

        if (!($dictionary instanceof LuxxPDF_Core_Type_Dictionary)) {
            $dictionary = $objectOrDictionary = self::createActionDictionary($dictionary);
        }

        if (!$dictionary->offsetExists('S') || $dictionary->getValue('S')->getValue() !== 'GoTo') {
            throw new InvalidArgumentException('The S entry in a go-to action shall be "GoTo".');
        }

        if (!$dictionary->offsetExists('D') &&
            !($dictionary->offsetExists('D')->ensure() instanceof LuxxPDF_Core_Type_Array) &&
            !($dictionary->offsetExists('D')->ensure() instanceof LuxxPDF_Core_Type_Name) &&
            !($dictionary->offsetExists('D')->ensure() instanceof LuxxPDF_Core_Type_StringValue)
        ) {
            throw new InvalidArgumentException('Missing or incorrect type of D entry in go-to action dictionary.');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Get the destination object.
     *
     * @param LuxxPDF_Core_Document $document
     * @throws BadMethodCallException
     * @return boolean|LuxxPDF_Core_Document_Destination
     */
    public function getDestination(LuxxPDF_Core_Document $document = null)
    {
        $dest = $this->_actionDictionary->offsetGet('D')->ensure();
        if ($dest instanceof LuxxPDF_Core_Type_StringValue || $dest instanceof LuxxPDF_Core_Type_Name) {
            if ($document === null) {
                throw new BadMethodCallException('To resolve a named destination the $document parameter has to be set.');
            }

            return LuxxPDF_Core_Document_Destination::findByName($document, $dest->getValue());
        }

        return new LuxxPDF_Core_Document_Destination($dest);
    }

    /**
     * Set the destination.
     *
     * @param string|LuxxPDF_Core_Type_Array|LuxxPDF_Core_Type_Name|LuxxPDF_Core_Type_String|LuxxPDF_Core_Document_Destination $destination
     * @throws InvalidArgumentException
     */
    public function setDestination($destination)
    {
        if (is_scalar($destination)) {
            $destination = new LuxxPDF_Core_Type_String($destination);
        } elseif ($destination instanceof LuxxPDF_Core_Document_Destination) {
            $destination = $destination->getDestinationArray();
        }

        if (!($destination instanceof LuxxPDF_Core_Type_Array) &&
            !($destination instanceof LuxxPDF_Core_Type_Name) &&
            !($destination instanceof LuxxPDF_Core_Type_StringValue)
        ) {
            throw new InvalidArgumentException('The $destination parameter has to be a PDF string, name or destination array.');
        }

        $this->_actionDictionary->offsetSet('D', $destination);
    }
}