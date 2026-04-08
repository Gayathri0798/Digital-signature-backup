<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Group.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * An optional content group
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_OptionalContent_Group
    implements LuxxPDF_Core_Resource
{
    /**
     * The optional content group dictionary
     *
     * @var LuxxPDF_Core_Type_Dictionary
     */
    protected $_dictionary;
    
    /**
     * The indirect object of this group
     * 
     * @var LuxxPDF_Core_Type_IndirectObjectInterface
     */
    protected $_indirectObject;
    
    /**
     * A usage helper class
     * 
     * @var LuxxPDF_Core_Document_OptionalContent_Group_Usage
     */
    protected $_usage;
    
    /**
     * Creates an optional content group dictionary.
     * 
     * @param string $name
     * @param string $encoding
     * @return LuxxPDF_Core_Type_Dictionary
     */
    static public function createOCGDictionary($name, $encoding = 'UTF-8')
    {
        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('Type', new LuxxPDF_Core_Type_Name('OCG', true));
        $dictionary->offsetSet('Name', new LuxxPDF_Core_Type_String(
            LuxxPDF_Core_Encoding::toPdfString($name, $encoding))
        );
        
        return $dictionary;
    }
    
    /**
     * The constructor.
     * 
     * @param LuxxPDF_Core_Type_IndirectObjectInterface|LuxxPDF_Core_Type_Dictionary|string $ocgDictionary
     * @throws InvalidArgumentException
     * @see createOCGDictionary()
     */
    public function __construct($ocgDictionary)
    {
        if (is_scalar($ocgDictionary)) {
            $args = func_get_args();
            $ocgDictionary = call_user_func_array(
                ['LuxxPDF_Core_Document_OptionalContent_Group', 'createOCGDictionary'],
                $args
            );
            unset($args);
        }
        
        if ($ocgDictionary instanceof LuxxPDF_Core_Type_IndirectObjectInterface) {
            $this->_indirectObject = $ocgDictionary;
            $ocgDictionary = $ocgDictionary->ensure();
        }

        if (!$ocgDictionary instanceof LuxxPDF_Core_Type_Dictionary) {
            throw new InvalidArgumentException(
                'Parameter has to be type of LuxxPDF_Core_Type_Dictionary'
            );
        }

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($ocgDictionary, 'Type', 'OCG')) {
            throw new InvalidArgumentException('Invalid or missing type value for optional content group.');
        }
        
        $this->_dictionary = $ocgDictionary;
    }

    /**
     * Release memory / cycled references.
     */
    public function cleanUp()
    {
        if (null !== $this->_usage) {
            $this->_usage->cleanUp();
            $this->_usage = null;
        }
    }
    
    /**
     * Gets the usage helper class.
     *
     * @return LuxxPDF_Core_Document_OptionalContent_Group_Usage
     */
    public function usage()
    {
        if (null === $this->_usage) {
            $this->_usage = new LuxxPDF_Core_Document_OptionalContent_Group_Usage($this);
        }
    
        return $this->_usage;
    }
    
    /**
     * Get the name of the optional content group.
     * 
     * @param string $encoding
     * @return string
     */
    public function getName($encoding = 'UTF-8')
    {
        return LuxxPDF_Core_Encoding::convertPdfString(
            $this->getDictionary()->getValue('Name')->ensure()->getValue(),
            $encoding
        );
    }
    
    /**
     * Set the name of the optional content group.
     * 
     * @param string $name
     * @param string $encoding
     */
    public function setName($name, $encoding = 'UTF-8')
    {
        $this->getDictionary()->getValue('Name')->ensure()->setValue(
            LuxxPDF_Core_Encoding::toPdfString($name, $encoding)
        );
    }
    
    /**
     * Get the dictionary of the optional content group.
     * 
     * @return LuxxPDF_Core_Type_Dictionary
     */
    public function getDictionary()
    {
        return $this->_dictionary;
    }
    
    /**
     * Get an indirect object for this optional content group.
     *
     * @see LuxxPDF_Core_Resource::getIndirectObject()
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_Type_IndirectObjectInterface
     * @throws InvalidArgumentException
     */
    public function getIndirectObject(LuxxPDF_Core_Document $document = null)
    {
        if (null === $this->_indirectObject) {
            if (null === $document) {
                throw new InvalidArgumentException('To initialize a new object $document parameter is not optional!');
            }
            
            $this->_indirectObject = $document->createNewObject($this->getDictionary());
        }
        
        return $this->_indirectObject;
    }
    
    /**
     * Get the resource type for optional content groups.
     *
     * @see LuxxPDF_Core_Resource::getResourceType()
     * @return string
     */
    public function getResourceType()
    {
        return LuxxPDF_Core_Resource::TYPE_PROPERTIES;
    }
}