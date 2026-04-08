<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 * @version    $Id: Owner.php 1317 2019-01-16 09:55:08Z  $
 */

/**
 * Class representing a raw PDF type.
 *
 * 
 * 
 * 
 * @subpackage Type
 * 
 */
class LuxxPDF_Core_Type_Raw
{
    /**
     * @var string
     */
    public $type;

    /**
     * @var mixed
     */
    public $value;

    /**
     * The constructor.
     *
     * @param integer $type
     * @param mixed $value
     */
    public function __construct($type = null, $value = null)
    {
        $this->type = $type;
        $this->value = $value;
    }
}