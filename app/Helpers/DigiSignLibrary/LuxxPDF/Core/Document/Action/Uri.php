<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Uri.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing an URI action
 *
 * Resolve a uniform resource identifier.
 * See PDF 32000-1:2008 - 12.6.4.7
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Action_Uri extends LuxxPDF_Core_Document_Action
{
    /**
     * Create an URI Action dictionary.
     *
     * @param string|LuxxPDF_Core_Type_String $uri
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createActionDictionary($uri)
    {
        if (is_scalar($uri)) {
            $uri = new LuxxPDF_Core_Type_String($uri);
        }

        if (!($uri instanceof LuxxPDF_Core_Type_StringValue)) {
            throw new InvalidArgumentException('The $uri parameter has to be a PDF string.');
        }

        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('S', new LuxxPDF_Core_Type_Name('URI', true));
        $dictionary->offsetSet('URI', $uri);

        return $dictionary;
    }

    /**
     * The constructor.
     *
     * @param string|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $objectOrDictionary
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

        if (!$dictionary->offsetExists('S') || $dictionary->getValue('S')->ensure()->getValue() !== 'URI') {
            throw new InvalidArgumentException('The S entry in a URI action shall be "URI".');
        }

        if (!$dictionary->offsetExists('URI') ||
            !($dictionary->offsetGet('URI')->ensure() instanceof LuxxPDF_Core_Type_StringValue)
        ) {
            throw new InvalidArgumentException('Missing or incorrect type of URI entry in URI action dictionary.');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Get the URI.
     *
     * @return string
     */
    public function getUri()
    {
        return $this->_actionDictionary->getValue('URI')->ensure(true)->getValue();
    }

    /**
     * Set the URI.
     *
     * @param string $uri
     */
    public function setUri($uri)
    {
        $this->_actionDictionary->getValue('URI')->ensure(true)->setValue($uri);
    }

    // TODO: Implement methods for "IsMap" key 
}