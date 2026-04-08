<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: JavaScript.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a JavaScript action
 *
 * Execute a JavaScript script.
 * See PDF 32000-1:2008 - 12.6.4.16
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Action_JavaScript extends LuxxPDF_Core_Document_Action
{
    /**
     * Create a JavaScript Action dictionary.
     *
     * @param string|LuxxPDF_Core_Type_String|LuxxPDF_Core_Type_HexString|LuxxPDF_Core_Type_Stream $javaScript
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createActionDictionary($javaScript)
    {
        if (is_scalar($javaScript)) {
            $javaScript = new LuxxPDF_Core_Type_String($javaScript);
        }

        if (!($javaScript instanceof LuxxPDF_Core_Type_StringValue) &&
            !($javaScript instanceof LuxxPDF_Core_Type_Stream)
        ) {
            throw new InvalidArgumentException(
                sprintf('Incorrect object type (%s) for JS entry in JavaScript action dictionary.' . get_class($javaScript))
            );
        }

        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('S', new LuxxPDF_Core_Type_Name('JavaScript', true));
        $dictionary->offsetSet('JS', $javaScript);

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

        if (!$dictionary->offsetExists('S') || $dictionary->getValue('S')->getValue() !== 'JavaScript') {
            throw new InvalidArgumentException('The S entry in a JavaScript action shall be "JavaScript".');
        }

        if (!$dictionary->offsetExists('JS')) {
            throw new InvalidArgumentException('Missing JS entry in JavaScript action dictionary.');
        }

        $js = $dictionary->getValue('JS')->ensure();
        if (!($js instanceof LuxxPDF_Core_Type_StringValue) &&
            !($js instanceof LuxxPDF_Core_Type_Stream)
        ) {
            throw new InvalidArgumentException(
                sprintf('Incorrect object type (%s) for JS entry in JavaScript action dictionary.' . get_class($js))
            );
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Get the JavaScript code.
     *
     * @return string
     */
    public function getJavaScript()
    {
        $js = $this->_actionDictionary->getValue('JS')->ensure();

        if ($js instanceof LuxxPDF_Core_Type_Stream) {
            return $js->getStream();
        }

        return $js->getValue();
    }

    /**
     * Set the JavaScript code.
     *
     * @param string $javaScript
     */
    public function setJavaScript($javaScript)
    {
        $js = $this->_actionDictionary->getValue('JS')->ensure();

        if ($js instanceof LuxxPDF_Core_Type_Stream) {
            $js->setStream($javaScript);
            return;
        }

        $js->setValue($javaScript);
    }
}