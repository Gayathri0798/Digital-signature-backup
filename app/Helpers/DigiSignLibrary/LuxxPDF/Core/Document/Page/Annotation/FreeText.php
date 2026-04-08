<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Highlight.php 1052 2017-05-18 09:49:46Z  $
 */

/**
 * Class representing a free text annotation
 *
 * See PDF 32000-1:2008 - 12.5.6.6
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 */
class LuxxPDF_Core_Document_Page_Annotation_FreeText
extends LuxxPDF_Core_Document_Page_Annotation_Markup
{
    /**
     * Intent constant
     *
     * @var string
     */
    const INTENT_FREE_TEXT = 'FreeText';

    /**
     * Intent constant
     *
     * @var string
     */
    const INTENT_FREE_TEXT_CALLOUT = 'FreeTextCallout';

    /**
     * Intent constant
     *
     * @var string
     */
    const INTENT_FREE_TEXT_TYPE_WRITER = 'FreeTextTypeWriter';

    /**
     * @var LuxxPDF_Core_Document_Page_Annotation_BorderStyle
     */
    protected $_borderStyle;

    /**
     * Creates an annotation dictionary.
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle|array $rect
     * @param string $fontName The font name, which is registered in the AcroForm DR dictionary.
     * @param int|float $fontSize The font size
     * @param int|float|string|array|LuxxPDF_Core_Type_Array $color See
     *                                  {@link LuxxPDF_Core_DataStructure_Color::createByComponents()} for more details.
     * @return LuxxPDF_Core_Type_Dictionary
     * @throws InvalidArgumentException
     */
    static public function createAnnotationDictionary($rect, $fontName, $fontSize = 12, $color = 0)
    {
        $dict = parent::_createAnnotationDictionary($rect, LuxxPDF_Core_Document_Page_Annotation_Link::TYPE_FREE_TEXT);

        $writer = new LuxxPDF_Core_Writer();
        LuxxPDF_Core_Type_Name::writePdfString($writer, $fontName);
        LuxxPDF_Core_Type_Numeric::writePdfString($writer, $fontSize);
        $writer->write(' Tf');

        if (!($color instanceof LuxxPDF_Core_DataStructure_Color)) {
            $color = LuxxPDF_Core_DataStructure_Color::createByComponents($color);
        }
        $color->draw($writer, false);
        $dict->offsetSet('DA', new LuxxPDF_Core_Type_String((string)$writer));

        return $dict;
    }

    /**
     * The constructor.
     *
     * If the parameter cannot be resolved as a dictionary all parameters were passed to the
     * {@link self::createAnnotationDictionary()} method.
     *
     * @param array|LuxxPDF_Core_Type_AbstractType|LuxxPDF_Core_Type_Dictionary|LuxxPDF_Core_Type_IndirectObjectInterface $objectOrDictionary
     * @throws InvalidArgumentException
     */
    public function __construct($objectOrDictionary)
    {
        $dictionary = $objectOrDictionary instanceof LuxxPDF_Core_Type_AbstractType
            ? $objectOrDictionary->ensure(true)
            : $objectOrDictionary;

        if (!($dictionary instanceof LuxxPDF_Core_Type_Dictionary)) {
            $args = func_get_args();
            $objectOrDictionary = $dictionary = call_user_func_array(
                ['self', 'createAnnotationDictionary'],
                $args
            );
            unset($args);
        }

        if (!LuxxPDF_Core_Type_Dictionary_Helper::keyHasValue($dictionary, 'Subtype', 'FreeText')) {
            throw new InvalidArgumentException('The Subtype entry in a free text annotation shall be "FreeText".');
        }

        parent::__construct($objectOrDictionary);
    }

    /**
     * Release cycled references.
     */
    public function cleanUp()
    {
        $this->_borderStyle->cleanUp();
        $this->_borderStyle = null;
        parent::cleanUp();
    }

    /**
     * Set the form of quadding (justification / align) that shall be used in displaying the annotation’s text.
     *
     * @see LuxxPDF_Core_Text::ALIGN_LEFT
     * @see LuxxPDF_Core_Text::ALIGN_CENTER
     * @see LuxxPDF_Core_Text::ALIGN_RIGHT
     * @param $align
     */
    public function setAlign($align)
    {
        $allowed = [
            LuxxPDF_Core_Text::ALIGN_LEFT,
            LuxxPDF_Core_Text::ALIGN_CENTER,
            LuxxPDF_Core_Text::ALIGN_RIGHT
        ];

        if (!in_array($align, $allowed)) {
            throw new InvalidArgumentException('Invalid align parameter "' . $align . '".');
        }

        $this->_annotationDictionary->offsetSet('Q', new LuxxPDF_Core_Type_Numeric(array_search($align, $allowed)));
    }

    /**
     * Get the form of quadding (justification / align) that shall be used in displaying the annotation’s text.
     *
     * @return mixed|string
     */
    public function getAlign()
    {
        $align = $this->_annotationDictionary->getValue('Q');
        if ($align === null) {
            return LuxxPDF_Core_Text::ALIGN_LEFT;
        }

        $align = $align->ensure()->getValue();
        $values = [
            LuxxPDF_Core_Text::ALIGN_LEFT,
            LuxxPDF_Core_Text::ALIGN_CENTER,
            LuxxPDF_Core_Text::ALIGN_RIGHT
        ];

        if (!isset($values[$align])) {
            return LuxxPDF_Core_Text::ALIGN_LEFT;
        }

        return $values[$align];
    }

    /**
     * Get the name describing the intent of the free text annotation.
     *
     * @return string
     */
    public function getIntent()
    {
        $intent = $this->_annotationDictionary->getValue('IT');
        if ($intent === null) {
            return self::INTENT_FREE_TEXT;
        }

        return $intent->ensure()->getValue();
    }

    /**
     * Set the name describing the intent of the free text annotation.
     *
     * @param string $intent
     */
    public function setIntent($intent)
    {
        if (!$intent || $intent === self::INTENT_FREE_TEXT) {
            $this->_annotationDictionary->offsetUnset('IT');
            return;
        }

        $allowed = [
            self::INTENT_FREE_TEXT_CALLOUT,
            self::INTENT_FREE_TEXT_TYPE_WRITER
        ];

        if (!in_array($intent, $allowed)) {
            throw new InvalidArgumentException('Invalid intent parameter "' . $intent . '".');
        }

        $this->_annotationDictionary->offsetSet('IT', new LuxxPDF_Core_Type_Name($intent));
    }

    /**
     * Set the array of four or six numbers specifying a callout line attached to the free text annotation.
     *
     * <code>
     * 1    2
     * <---\
     *      \
     *       \
     *        3
     * </code>
     *
     * @param $x1OrPoints
     * @param null $y1
     * @param null $x2
     * @param null $y2
     * @param null $x3
     * @param null $y3
     */
    public function setCalloutLine($x1OrPoints, $y1 = null, $x2 = null, $y2 = null, $x3 = null, $y3 = null)
    {
        if ($x1OrPoints === false) {
            $this->_annotationDictionary->offsetUnset('CL');
            return;
        }

        if (!is_array($x1OrPoints)) {
            $x1OrPoints = func_get_args();
        }

        $count = count($x1OrPoints);
        if ($count !== 4 && $count !== 6) {
            throw new InvalidArgumentException('Method needs 4 or 6 arguments or an array of 4 or 6 values.');
        };

        $points = array_map(static function($value) {
            return new LuxxPDF_Core_Type_Numeric($value);
        }, $x1OrPoints);

        $this->_annotationDictionary->offsetSet('CL', new LuxxPDF_Core_Type_Array($points));
    }

    /**
     * Get the array of four or six numbers specifying a callout line attached to the free text annotation.
     *
     * @return array|bool
     */
    public function getCalloutLine()
    {
        $calloutLine = $this->_annotationDictionary->getValue('CL');
        if ($calloutLine === null) {
            return null;
        }

        $values = $calloutLine->ensure()->getValue();
        $result = [];
        foreach ($values as $value) {
            $result[] = $value->ensure()->toPhp();
        }

        return $result;
    }

    /**
     * Get the border style object.
     *
     * @return null|LuxxPDF_Core_Document_Page_Annotation_BorderStyle
     */
    public function getBorderStyle()
    {
        if (null === $this->_borderStyle) {
            $this->_borderStyle = new LuxxPDF_Core_Document_Page_Annotation_BorderStyle($this);
        }

        return $this->_borderStyle;
    }

    /**
     * Get the border effect object.
     *
     * @param bool $create
     * @return null|LuxxPDF_Core_Document_Page_Annotation_BorderEffect
     */
    public function getBorderEffect($create = false)
    {
        $be = $this->_annotationDictionary->getValue('BE');
        if ($be === null) {
            if (false == $create) {
                return null;
            }

            $be = new LuxxPDF_Core_Type_Dictionary();
            $this->_annotationDictionary->offsetSet('BE', $be);
        }

        return new LuxxPDF_Core_Document_Page_Annotation_BorderEffect($be);
    }

    /**
     * Get the rectangle describing the difference between the Rect entry and the inner text rectangle.
     *
     * @return null|LuxxPDF_Core_DataStructure_Rectangle
     */
    public function getDifferencesRect()
    {
        $differencesRect = $this->_annotationDictionary->getValue('RD');
        if ($differencesRect === null) {
            return null;
        }

        $differencesRect = $differencesRect->ensure();

        return new LuxxPDF_Core_DataStructure_Rectangle($differencesRect);
    }

    /**
     * Set the rectangle describing the difference between the Rect entry and the inner text rectangle.
     *
     * PDF 32000-1:2008 - Table 174
     * <cite>
     * The four numbers correspond to the differences in default user space between the left, top, right, and bottom
     * coordinates of Rect and those of the inner rectangle, respectively. Each value shall be greater than or equal to
     * 0. The sum of the top and bottom differences shall be less than the height of Rect, and the sum of the left and
     * right differences shall be less than the width of Rect.
     * </cite>
     *
     * @param LuxxPDF_Core_DataStructure_Rectangle $differencesRect
     */
    public function setDifferencesRect(LuxxPDF_Core_DataStructure_Rectangle $differencesRect)
    {
        if (array_sum($differencesRect->toPhp()) == 0) {
            $this->_annotationDictionary->offsetUnset('RD');
            return;
        }

        $this->_annotationDictionary->offsetSet('RD', $differencesRect->getValue());
    }


    /**
     * Get the line ending style.
     *
     * @return string
     */
    public function getLineEndingStyle()
    {
        $le = $this->_annotationDictionary->getValue('LE');
        if (null === $le) {
            return LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle::NONE;
        }

        return $le->ensure()->toPhp();
    }

    /**
     * Set the line ending styles.
     *
     * @see LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle
     * @param string $lineEndingStyle
     */
    public function setLineEndingStyle($lineEndingStyle)
    {
        if (
            $lineEndingStyle === false ||
            $lineEndingStyle === LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle::NONE
        ) {
            $this->_annotationDictionary->offsetUnset('LE');
            return;
        }

        $allowed = LuxxPDF_Core_Document_Page_Annotation_LineEndingStyle::getAll();

        if (!in_array($lineEndingStyle, $allowed)) {
            throw new InvalidArgumentException('Invalid line ending style parameter "' . $lineEndingStyle . '".');
        }

        $this->_annotationDictionary->offsetSet('LE', new LuxxPDF_Core_Type_Name($lineEndingStyle));
    }
}