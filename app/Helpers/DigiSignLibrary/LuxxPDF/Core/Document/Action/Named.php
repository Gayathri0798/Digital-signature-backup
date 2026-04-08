<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Named.php 1407 2020-01-28 08:56:29Z  $
 */

/**
 * Class representing a Named action
 *
 * Execute an action predefined by the conforming reader.
 * See PDF 32000-1:2008 - 12.6.4.11
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Action_Named extends LuxxPDF_Core_Document_Action
{
    /**
     * Name defined in PDF 32000-1:2008
     *
     * @var string
     */
    const NEXT_PAGE = 'NextPage';

    /**
     * Name defined in PDF 32000-1:2008
     *
     * @var string
     */
    const PREV_PAGE = 'PrevPage';

    /**
     * Name defined in PDF 32000-1:2008
     *
     * @var string
     */
    const FIRST_PAGE = 'FirstPage';

    /**
     * Name defined in PDF 32000-1:2008
     *
     * @var string
     */
    const LAST_PAGE = 'LastPage';

    /* Acrobat specific */

    /**
     * Additional names used by Adobe Acrobat: Print
     *
     * @var string
     */
    const PRINT_DOCUMENT = 'Print';

    /**
     * Additional names used by Adobe Acrobat
     *
     * @var string
     */
    const GO_TO_PAGE = 'GoToPage';

    /**
     * Additional names used by Adobe Acrobat: Previous View
     *
     * @var string
     */
    const GO_BACK = 'GoBack';

    /**
     * Create a named action dictionary.
     *
     * @param string $name
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createActionDictionary($name)
    {
        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('S', new LuxxPDF_Core_Type_Name('Named', true));
        $dictionary->offsetSet('N', new LuxxPDF_Core_Type_Name($name));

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

        if (!$dictionary->offsetExists('S') || $dictionary->getValue('S')->getValue() !== 'Named') {
            throw new InvalidArgumentException('The S entry in a named action shall be "Named".');
        }

        if (!$dictionary->offsetExists('N') || !($dictionary->getValue('N') instanceof LuxxPDF_Core_Type_Name)) {
            throw new InvalidArgumentException('Missing or incorrect type of N entry in named action dictionary.');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Get the name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->_actionDictionary->getValue('N')->ensure(true)->getValue();
    }

    /**
     * Set the name.
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->_actionDictionary->getValue('N')->ensure(true)->setValue($name);
    }

}