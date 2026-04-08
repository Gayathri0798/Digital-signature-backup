<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: AcroForm.php 1465 2020-05-04 08:58:39Z  $
 */

/**
 * Class representing a basic AcroForm
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Catalog_AcroForm
{
    /**
     * The documents catalog instance
     *
     * @var LuxxPDF_Core_Document
     */
    protected $_catalog;

    /**
     * The AcroForm dictionary
     *
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_dictionary;

    /**
     * Resolves the qualified name of a form field.
     *
     * @param LuxxPDF_Core_Type_Dictionary $terminalFieldDictionary The terminal field of the form field
     * @param boolean $asArray
     * @return string|array In UTF-8 encoding
     */
    static public function resolveFieldName(LuxxPDF_Core_Type_Dictionary $terminalFieldDictionary, $asArray = false)
    {
        $names = [];

        $p = $terminalFieldDictionary;
        while ($p !== false) {
            if ($p->offsetExists('T')) {
                $names[] = $p->getValue('T')->ensure(true)->getValue();
            }

            if ($p->offsetExists('Parent')) {
                $p = $p->getValue('Parent')->ensure(true);
            } else {
                $p = false;
            }
        }

        $names = array_map(['LuxxPDF_Core_Encoding', 'convertPdfString'], $names);

        if ($asArray === false) {
            return implode('.', array_reverse($names));
        }

        return array_reverse($names);
    }

    /**
     * The constructor.
     *
     * @param LuxxPDF_Core_Document_Catalog $catalog
     */
    public function __construct(LuxxPDF_Core_Document_Catalog $catalog)
    {
        $this->_catalog = $catalog;
    }

    /**
     * Get the document instance.
     *
     * @return LuxxPDF_Core_Document
     */
    public function getDocument()
    {
        return $this->_catalog->getDocument();
    }

    /**
     * Release cycled references.
     */
    public function cleanUp()
    {
        $this->_dictionary = null;
        $this->_catalog = null;
    }

    /**
     * Get and creates the AcroForm dictionary.
     *
     * @param boolean $create
     * @return boolean|LuxxPDF_Core_Type_Dictionary
     * @throws LuxxPDF_Core_SecHandler_Exception
     */
    public function getDictionary($create = false)
    {
        $root = $this->getDocument()->getCatalog()->getDictionary($create);
        if ($root) {
            if ($root->offsetExists('AcroForm')) {
                try {
                    $this->_dictionary = $root->offsetGet('AcroForm')->ensure(true);
                } catch (LuxxPDF_Core_Type_IndirectReference_Exception $e) {
                    // In that case the AcroForm could not be resolved
                }
            }

            if (
                $this->_dictionary !== null &&
                !($this->_dictionary instanceof LuxxPDF_Core_Type_Dictionary)
            ) {
                $this->_dictionary = null;
                $root->offsetUnset('AcroForm');
            }

            if ($create === true && $this->_dictionary === null) {
                $this->_dictionary = new LuxxPDF_Core_Type_Dictionary();
                $object = $this->getDocument()->createNewObject($this->_dictionary);
                $root->offsetSet('AcroForm', $object);
            }
        }

        return $this->_dictionary === null
            ? false
            : $this->_dictionary;
    }

    /**
     * Get and creates the fields array.
     *
     * @param boolean $create
     * @return LuxxPDF_Core_Type_Array|false
     */
    public function getFieldsArray($create = false)
    {
        $dictionary = $this->getDictionary($create);
        if ($dictionary === false) {
            return false;
        }

        if ($dictionary->offsetExists('Fields') === false) {
            $fields = new LuxxPDF_Core_Type_Array();
            $dictionary->offsetSet('Fields', $fields);
            return $fields;
        }

        return $dictionary->getValue('Fields')->ensure(true);
    }

    /**
     * Get and creates the calculation order array.
     *
     * @param boolean $create
     * @return LuxxPDF_Core_Type_Array|false
     */
    public function getCalculationOrderArray($create = false)
    {
        $dictionary = $this->getDictionary($create);
        if ($dictionary === false) {
            return false;
        }

        if ($dictionary->offsetExists('CO') === false) {
            $co = new LuxxPDF_Core_Type_Array();
            $dictionary->offsetSet('CO', $co);
            return $co;
        }

        return $dictionary->getValue('CO')->ensure();
    }

    /**
     * Checks if the NeedAppearances flag is set or not.
     *
     * @return boolean
     */
    public function isNeedAppearancesSet()
    {
        $dictionary = $this->getDictionary();
        if ($dictionary && $dictionary->offsetExists('NeedAppearances')) {
            return $dictionary->offsetGet('NeedAppearances')->ensure()->getValue();
        }

        return false;
    }

    /**
     * Set the NeedAppearances flag.
     *
     * This flag indicates the viewer to rerender the form field appearances.
     *
     * @param boolean $needAppearances
     * @return void
     */
    public function setNeedAppearances($needAppearances = true)
    {
        if ($needAppearances == $this->isNeedAppearancesSet()) {
            return;
        }

        $dictionary = $this->getDictionary($needAppearances);
        if ($needAppearances == false) {
            if ($dictionary === false) {
                return;
            }

            $dictionary->offsetUnset('NeedAppearances');
        } else {
            $dictionary->offsetSet('NeedAppearances', new LuxxPDF_Core_Type_Boolean($needAppearances));
        }
    }

    /**
     * Add default values and resources to the AcroForm dictionary.
     *
     * This is needed to avoid undefined behavior in adobe reader.
     * If for example base fonts are missing, the file is digital signed and
     * include links, the signature panel will never be displayed.
     */
    public function addDefaultEntriesAndValues()
    {
        $dictionary = $this->getDictionary(true);

        if ($dictionary->offsetExists('Fields') === false) {
            $dictionary->offsetSet('Fields', new LuxxPDF_Core_Type_Array());
        }

        if ($dictionary->offsetExists('CO') === false) {
            $dictionary->offsetSet('CO', new LuxxPDF_Core_Type_Array());
        }

        // Create default resources and default appearance commands
        if ($dictionary->offsetExists('DR') === false) {
            $dictionary->offsetSet('DR', new LuxxPDF_Core_Type_Dictionary());
        }

        /** @var LuxxPDF_Core_Type_Dictionary $drDictionary */
        $drDictionary = $dictionary->getValue('DR')->ensure(true);
        if (!$drDictionary->offsetExists('Font')) {
            $drDictionary->offsetSet('Font', new LuxxPDF_Core_Type_Dictionary());
        }

        /** @var LuxxPDF_Core_Type_Dictionary $fontDictionary */
        $fontDictionary = $drDictionary->getValue('Font')->ensure(true);
        if (!$fontDictionary->offsetExists('Helv')) {
            $helvetica = $this->getDocument()->createNewObject(LuxxPDF_Core_Font_Standard_Helvetica::getDefaultDictionary());
            $fontDictionary->offsetSet('Helv', $helvetica);
        }

        if (!$fontDictionary->offsetExists('ZaDb')) {
            $zapfDingbats = $this->getDocument()->createNewObject(LuxxPDF_Core_Font_Standard_ZapfDingbats::getDefaultDictionary());
            $fontDictionary->offsetSet('ZaDb', $zapfDingbats);
        }

        if (!$dictionary->offsetExists('DA')) {
            $dictionary->offsetSet('DA', new LuxxPDF_Core_Type_String('/Helv 0 Tf 0 g '));
        }
    }

    /**
     * Get the default resources of the AcroForm.
     *
     * @param bool $create
     * @param null $entryKey
     * @return array|bool|LuxxPDF_Core_Type_Dictionary
     */
    public function getDefaultResources($create = false, $entryKey = null)
    {
        $dictionary = $this->getDictionary($create);
        if ($dictionary === false) {
            return false;
        }

        if (!$dictionary->offsetExists('DR')) {
            if ($create === false) {
                return false;
            }

            $dictionary->offsetSet('DR', new LuxxPDF_Core_Type_Dictionary());
        }

        $resources = $dictionary->getValue('DR')->ensure();
        if ($entryKey === null) {
            return $resources;
        }

        if (!$resources->offsetExists($entryKey)) {
            if ($create === false) {
                return false;
            }

            $resources->offsetSet($entryKey, new LuxxPDF_Core_Type_Dictionary());
        }

        return $resources->offsetGet($entryKey)->ensure();
    }

    /**
     * Adds a resource.
     *
     * @param string|LuxxPDF_Core_Resource $type
     * @param null|LuxxPDF_Core_Resource|LuxxPDF_Core_Type_IndirectObjectInterface $object
     * @return string
     * @throws InvalidArgumentException
     */
    public function addResource($type, $object = null)
    {
        if ($type instanceof LuxxPDF_Core_Resource) {
            $object = $type->getIndirectObject($this->getDocument());
            $type = $type->getResourceType();
        }

        if ($object instanceof LuxxPDF_Core_Resource) {
            $object = $object->getIndirectObject($this->getDocument());
        }

        if (!($object instanceof LuxxPDF_Core_Type_IndirectObjectInterface)) {
            throw new InvalidArgumentException('$object has to be an instance of LuxxPDF_Core_Type_IndirectObjectInterface or LuxxPDF_Core_Resource');
        }

        $resources = $this->getDefaultResources(true, $type);

        foreach ($resources AS $name => $resourceValue) {
            if ($resourceValue instanceof LuxxPDF_Core_Type_IndirectObjectInterface &&
                $resourceValue->getObjectIdent() === $object->getObjectIdent()
            ) {
                return $name;
            }
        }

        switch ($type) {
            case LuxxPDF_Core_Resource::TYPE_FONT:
                $prefix = 'F';
                break;
            case LuxxPDF_Core_Resource::TYPE_X_OBJECT:
                $prefix = 'I';
                break;
            case LuxxPDF_Core_Resource::TYPE_EXT_G_STATE:
                $prefix = 'GS';
                break;
            case LuxxPDF_Core_Resource::TYPE_COLOR_SPACE:
                $prefix = 'CS';
                break;
            case LuxxPDF_Core_Resource::TYPE_PATTERN:
                $prefix = 'P';
                break;
            case LuxxPDF_Core_Resource::TYPE_SHADING:
                $prefix = 'SH';
                break;
            case LuxxPDF_Core_Resource::TYPE_PROPERTIES:
                $prefix = 'PR';
                break;
            case LuxxPDF_Core_Resource::TYPE_PROC_SET:
                throw new InvalidArgumentException('Invalid resource type (' . $type . ')');
            default:
                $prefix = 'X';
        }

        $i = 0;
        while ($resources->offsetExists(($name = $prefix . ++$i))) {
            ;
        }

        $resources->offsetSet($name, $object);

        return $name;
    }

    /**
     * Get the terminal fields objects of a document.
     *
     * @return LuxxPDF_Core_Type_IndirectObjectInterface[]
     */
    public function getTerminalFieldsObjects()
    {
        $objects = [];
        $this->_readTerminalFieldsObjects(null, $objects);

        return array_values($objects);
    }

    /**
     * Checks if a XFA key is present.
     *
     * @return boolean
     */
    public function isXfaForm()
    {
        $dictionary = $this->getDictionary();
        if ($dictionary !== false && $dictionary->offsetExists('XFA')) {
            return true;
        }

        return false;
    }

    /**
     * Removes the XFA entry if present.
     *
     * @return bool
     * @throws LuxxPDF_Core_SecHandler_Exception
     */
    public function removeXfaInformation()
    {
        $dictionary = $this->getDictionary();
        if (
            $dictionary !== false && $dictionary->offsetExists('XFA') &&
            LuxxPDF_Core_SecHandler::checkPermission(
                $this->_catalog->getDocument(),
                LuxxPDF_Core_SecHandler::PERM_MODIFY
        )) {
            $dictionary->offsetUnset('XFA');
            return true;
        }

        return false;
    }

    /**
     * Read all terminal fields objects.
     *
     * @param array|null $fields
     * @param array $objects
     */
    private function _readTerminalFieldsObjects(array $fields = null, array &$objects = null)
    {
        if ($fields === null) {
            $acroForm = $this->getDictionary();

            if ($acroForm && $acroForm->offsetExists('Fields')) {
                // A field that has children that are fields is called a non-terminal field.
                // A field that does not have children that are fields is called a terminal field.
                $fields = $acroForm->offsetGet('Fields')->getValue()->ensure(true);
                $this->_readTerminalFieldsObjects($fields->getValue(), $objects);
            }

            return;
        }

        foreach ($fields AS $field) {
            try {
                $fieldsDict = $field->ensure(true);
            } catch (LuxxPDF_Core_Type_IndirectReference_Exception $e) {
                continue;
            }

            if (!$fieldsDict instanceof LuxxPDF_Core_Type_Dictionary) {
                continue;
            }

            if ($fieldsDict->offsetExists('Kids')) {
                $kids = $fieldsDict->offsetGet('Kids')->getValue()->ensure(true)->getValue();
                $this->_readTerminalFieldsObjects($kids, $objects);

            } else {
                // Check for validity
                if (
                    false === LuxxPDF_Core_Type_Dictionary_Helper::resolveAttribute($fieldsDict, 'FT', false)
                ) {
                    continue;
                }

                // Some faulty documents uses one widget annotation several times in a Kids array.
                // So simply limit this to unique object ids:
                /** @var LuxxPDF_Core_Type_IndirectObjectInterface $fieldObject */
                $fieldObject = $field->getValue();
                $objectKey = $fieldObject->getObjectIdent();
                if (isset($objects[$objectKey])) {
                    continue;
                }

                $objects[$objectKey] = $fieldObject;
            }
        }
    }
}