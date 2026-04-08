<?php 
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Helper.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * Helper class for handling of dictionaries
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Dictionary_Helper
{
    /**
     * Resolves an attributes value by name.
     *
     * If the $name key is in the dictionary this will return the value of this entry.
     *
     * If the $parent key is in the dictionary and is also a dictionary this will search
     * the $name key in this and return it if found.
     *
     * If nothing is found $default will be returned.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dict
     * @param string $name
     * @param null $default
     * @param bool $ensure
     * @param string $parentName
     * @return null|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_Array
     */
    static public function resolveAttribute(
    	LuxxPDF_Core_Type_Dictionary $dict,
        $name,
        $default = null,
        $ensure = true,
        $parentName = 'Parent'
    )
    {
    	$p = $dict;
    	while ($p !== false) {
    		if ($p->offsetExists($name)) {
    			if ($ensure) {
                    return $p->offsetGet($name)->ensure();
                }
    			return $p->offsetGet($name)->getValue();
    		}
    
    		if ($p->offsetExists($parentName)) {
    			$p = $p->offsetGet($parentName)->ensure();
                if(!($p instanceof LuxxPDF_Core_Type_Dictionary)) {
                    $p = false;
                }
    		} else {
    			$p = false;
    		}
    	}
    
    	return $default;
    }
    
    /**
     * Resolves an dictionary in a tree containing a specific name.
     *
     * If the $name key is in the dictionary this will return the dictionary.
     *
     * If the $parent key is in the dictionary and is also a dictionary this will search
     * the $name key in this and return the child dictionary.
     *
     * If nothing is found false will be returned.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dict
     * @param string $name attribute/key name
     * @param string $parentName
     * @return LuxxPDF_Core_Type_Dictionary|boolean
     */
    static public function resolveDictionaryByAttribute(
        LuxxPDF_Core_Type_Dictionary $dict,
        $name,
        $parentName = 'Parent'
    )
    {
    	$p = $dict;
    	while (false !== $p) {
    		if ($p->offsetExists($name)) {
                return $p;
            }
    
    		if ($p->offsetExists($parentName)) {
    			$p = $p->offsetGet($parentName)->ensure(true);
                if(!($p instanceof LuxxPDF_Core_Type_Dictionary)) {
                    $p = false;
                }
    		} else {
    			$p = false;
    		}
    	}
    
    	return false;
    }
    
    /**
     * Resolves an object in a tree containing a specific name.
     *
     * @param LuxxPDF_Core_Type_IndirectObjectInterface $object
     * @param string $name attribute/key name
     * @param string $parentName
     * @return boolean|LuxxPDF_Core_Type_IndirectObjectInterface
     * @todo move to an object helper class
     */
    static public function resolveObjectByAttribute(
		LuxxPDF_Core_Type_IndirectObjectInterface $object,
        $name,
		$parentName = 'Parent'
    )
    {
    	$p = $object;
    	while ($p !== false) {
            if (!($p instanceof LuxxPDF_Core_Type_AbstractType)) {
                return false;
            }

            /** @var LuxxPDF_Core_Type_Dictionary $_p */
    	    $_p = $p->ensure(true);

            if (!($_p instanceof ArrayAccess)) {
                return false;
            }

    		if ($_p->offsetExists($name)) {
                return $p;
            }
    
    		if ($_p->offsetExists($parentName)) {
    			$p = $_p->getValue($parentName)->getValue();
    		} else {
    			$p = false;
    		}
    	}
    
    	return false;
    }
    
    /**
     * Checks if a value of a key equals an expected value.
     * 
     * @param LuxxPDF_Core_Type_Dictionary $dictionary
     * @param string $key
     * @param mixed $value
     * @return boolean
     */
    static public function keyHasValue(LuxxPDF_Core_Type_Dictionary $dictionary, $key, $value)
    {
        if ($dictionary->offsetExists($key) === false) {
            return false;
        }

        try {
            return $dictionary->getValue($key)->ensure()->getValue() === $value;
        } catch (LuxxPDF_Core_Type_IndirectReference_Exception $e) {
            return false;
        }
    }


    /**
     * Get the value.
     *
     * @param LuxxPDF_Core_Type_Dictionary $dictionary
     * @param string $key
     * @param null|mixed $defaultValue
     * @param boolean $phpValueFromScalarTypes
     * @return null
     */
    static public function getValue(
        LuxxPDF_Core_Type_Dictionary $dictionary,
        $key,
        $defaultValue = null,
        $phpValueFromScalarTypes = false
    )
    {
        if ($dictionary->offsetExists($key)) {
            try {
                $value = $dictionary->getValue($key)->ensure();
            } catch (LuxxPDF_Core_Type_IndirectReference_Exception $e) {
                $value = $defaultValue;
            }

            if ($phpValueFromScalarTypes && $value instanceof LuxxPDF_Core_Type_ScalarValue) {
                return $value->getValue();
            }

            return $value;
        }
        
        return $defaultValue;
    }
}