<?php
/**
 * 
 *
 * 
 * 
 * 
 * 
 * @version    $Id: MarkedContent.php 1475 2020-06-03 10:40:29Z  $
 */

/**
 * A canvas helper class for marked content operators
 *
 * 
 * 
 * 
 * @subpackage Canvas
 * 
 */
class LuxxPDF_Core_Canvas_MarkedContent extends LuxxPDF_Core_Canvas_Operators
{
    /**
     * Begin a marked content sequence.
     * 
     * @param string $tag
     * @param LuxxPDF_Core_Resource|LuxxPDF_Core_Type_Dictionary $properties
     * @return LuxxPDF_Core_Canvas_MarkedContent
     */
    public function begin($tag, $properties = null)
    {
        LuxxPDF_Core_Type_Name::writePdfString($this->_canvas, $tag);
        if ($properties === null) {
            $this->_canvas->write(" BMC\n");

        } else {
            if ($properties instanceof LuxxPDF_Core_Resource) {
                $name = $this->_canvas->addResource($properties);
                LuxxPDF_Core_Type_Name::writePdfString($this->_canvas, $name);
            } elseif ($properties instanceof LuxxPDF_Core_Type_Dictionary) {
                try {
                    $string = $properties->toPdfString();
                    $this->_canvas->write($string);
                } catch (InvalidArgumentException $e) {
                    throw new InvalidArgumentException(
                        'Property list cannot hold indirect references. You need to create a ' .
                        'LuxxPDF_Core_Resource instance in that case.',
                        null,
                        $e
                    );
                }
            } else {
                throw new InvalidArgumentException(
                    'Argument needs to be an instance of LuxxPDF_Core_Resource or LuxxPDF_Core_Type_Dictionary.'
                );
            }

            $this->_canvas->write(" BDC\n");
        }
        
        return $this;
    }
    
    /**
     * End a marked content stream.
     * 
     * @return LuxxPDF_Core_Canvas_MarkedContent
     */
    public function end()
    {
        $this->_canvas->write("\nEMC\n");
        
        return $this;
    }

    // TODO: MP and DP
}