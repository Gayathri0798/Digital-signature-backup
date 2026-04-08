<?php
/**
 * 
 *
 * 
 * 
 * 
 * @subpackage Document
 * 
 * @version    $Id: Png.php 1409 2020-01-30 14:40:05Z  $
 */

/**
 * Class representing an PNG image
 *
 * 
 * 
 * 
 * @subpackage Image
 * 
 */
class LuxxPDF_Core_Image_Png extends LuxxPDF_Core_Image
{
    /**
     * Palette data
     *
     * @var string
     */
    protected $_palette = '';

    /**
     * Transparency data
     *
     * @var array
     */
    protected $_transparency = [];

    /**
     * Image stream data
     *
     * @var resource
     */
    protected $_imageData;

    /**
     * Defines wheter the image is interlaced or not
     *
     * @var bool
     */
    protected $_isInterlaced;

    /**
     * Close the image stream.
     */
    public function __destruct()
    {
        fclose($this->_imageData);
    }

    /**
     * Processes the image data so all needed information is available.
     *
     * @throws LuxxPDF_Core_Image_Exception
     */
    protected function _process()
    {
        $this->_binaryReader->reset(8, 4);

        $dataLength = $this->_binaryReader->readUInt32();
        if (13 !== $dataLength) {
            throw new LuxxPDF_Core_Image_Exception(sprintf('Invalid IHDR chunk length (%s).', $dataLength));
        }

        $chunkName = $this->_binaryReader->readBytes(4);
        if ('IHDR' !== $chunkName) {
            throw new LuxxPDF_Core_Image_Exception(sprintf('Invalid chunk name (%s).', $chunkName));
        }

        $this->_width = $this->_binaryReader->readUInt32();
        $this->_height = $this->_binaryReader->readUInt32();
        $this->_bitsPerComponent = $this->_binaryReader->readUInt8();
        $this->_colorSpace = $this->_binaryReader->readUInt8();

        if (0 !== $this->_binaryReader->readUInt8()) {
            throw new LuxxPDF_Core_Image_Exception('Unknown compression method.');
        }

        if (0 !== $this->_binaryReader->readUInt8()) {
            throw new LuxxPDF_Core_Image_Exception('Unknown filter method.');
        }

        $this->_isInterlaced = $this->_binaryReader->readUInt8() !== 0;
        if ($this->_isInterlaced) {
            throw new LuxxPDF_Core_Image_Exception('Interlaced PNG images are not supported.');
        }

        $this->_binaryReader->skip(4);

        $this->_imageData = fopen('php://temp', 'wb+');

        do {
            $dataLength = $this->_binaryReader->readUInt32();
            $chunkName = $this->_binaryReader->readBytes(4);

            switch($chunkName) {
                case 'PLTE':
                    $this->_palette = $this->_binaryReader->readBytes($dataLength);
                    $this->_binaryReader->skip(4);
                    break;

                case 'tRNS':
                    $transparency = $this->_binaryReader->readBytes($dataLength);

                    /* Most viewer applications do not conform to the specification here. They only support 8bit
                     * values instead of 16bit but the specification says: "range 0 to 2BitsPerComponent - 1".
                     */
                    $f = static function($pos) use ($transparency) {
                        return LuxxPDF_Core_BitConverter::formatFromUInt16($transparency[$pos] . $transparency[$pos + 1]);
                    };

                    if ($this->_colorSpace === 0) { // Grayscale
                        $g = $f(0);
                        $this->_transparency = [$g, $g];
                    } elseif ($this->_colorSpace === 2) { // RGB
                        list($r, $g, $b) = [$f(0), $f(2), $f(4)];
                        $this->_transparency = [$r, $r, $g, $g, $b, $b];
                    } elseif ($this->_colorSpace === 3) { // Palette
                        // check for only on/off values
                        $singleAlphaChannel = true;
                        for ($byte = 0, $length = strlen($transparency); $byte < $length; $byte++) {
                            if ($transparency[$byte] !== "\x00" && $transparency[$byte] !== "\xFF") {
                                $singleAlphaChannel = false;
                            }
                        }

                        if ($singleAlphaChannel) {
                            $pos = strpos($transparency, "\x00");
                            if ($pos !== false) {
                                $this->_transparency = [$pos, $pos];
                            }
                        } else {
                            $this->_transparency = $transparency;
                        }

                    }
                    $this->_binaryReader->skip(4);
                    break;

                case 'IDAT':
                    $reader = $this->_binaryReader->getReader();
                    $readerStream = $reader->getStream();
                    $pos = $reader->getPos();
                    $bytesToRead = $dataLength;

                    while ($bytesToRead > 0) {
                        $readBytes = stream_copy_to_stream($readerStream, $this->_imageData, $bytesToRead, $pos + $reader->getOffset());
                        $bytesToRead -= $readBytes;
                        $pos += $readBytes;

                        if ($readBytes === 0 && $bytesToRead > 0) {
                            throw new LuxxPDF_Core_Image_Exception('Incomplete image stream data.');
                        }
                    }

                    $this->_binaryReader->reset($pos + $reader->getOffset() + 4, 8);
                    break;

                case 'pHYs':
                    $densityX = $this->_binaryReader->readUInt32();
                    $densityY = $this->_binaryReader->readUInt32();
                    $units = $this->_binaryReader->readUInt8();

                    // units per meter
                    if (1 === $units) {
                        $this->_dpiX = $densityX * 0.0254;
                        $this->_dpiY = $densityY * 0.0254;
                    }

                    // else it is a ratio

                    $this->_binaryReader->skip(4);
                    break;

                case 'IEND':
                    break;

                default:
                    $this->_binaryReader->skip($dataLength + 4);
            }

        } while($dataLength);
    }

    /**
     * Converts the PNG image to an external object.
     *
     * @see LuxxPDF_Core_Image::toXObject()
     * @param LuxxPDF_Core_Document $document
     * @return LuxxPDF_Core_XObject_Image
     * @throws LuxxPDF_Core_Filter_Exception
     * @throws LuxxPDF_Core_Image_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    public function toXObject(LuxxPDF_Core_Document $document)
    {
        $bitsPerComponent = $this->getBitsPerComponent();

        $colorSpace = $this->getColorSpace();
        switch ($colorSpace) {
            case 0:
            case 4:
                $colorSpace = 'DeviceGray';
                break;
            case 2:
            case 6:
                $colorSpace = 'DeviceRGB';
                break;
            case 3:
                $colorSpace = 'Indexed';
                if ('' === $this->_palette) {
                    throw new LuxxPDF_Core_Image_Exception('Palette missing in PNG image.');
                }
                break;
            default:
                throw new LuxxPDF_Core_Image_Exception('Unknown color type: ' . $colorSpace);
        }

        $decodeParameters = new LuxxPDF_Core_Type_Dictionary();
        $decodeParameters->offsetSet('Predictor', new LuxxPDF_Core_Type_Numeric(15));
        $decodeParameters->offsetSet('Colors', new LuxxPDF_Core_Type_Numeric($colorSpace == 'DeviceRGB' ? 3 : 1));
        $decodeParameters->offsetSet('BitsPerComponent', new LuxxPDF_Core_Type_Numeric($bitsPerComponent));
        $decodeParameters->offsetSet('Columns', new LuxxPDF_Core_Type_Numeric($this->getWidth()));

        // temp var needed because of a bug in zend_guard 5.3 otherwise there will be a segmentation fault
        $imageData = $this->_extractAlphaChannel($decodeParameters->toPhp());
        list($colorImageData, $alphaImageData) = $imageData;
        unset($imageData);

        $dictionary = new LuxxPDF_Core_Type_Dictionary();
        $dictionary->offsetSet('Type', new LuxxPDF_Core_Type_Name('XObject', true));
        $dictionary->offsetSet('Subtype', new LuxxPDF_Core_Type_Name('Image', true));
        $dictionary->offsetSet('Width', new LuxxPDF_Core_Type_Numeric($this->getWidth()));
        $dictionary->offsetSet('Height', new LuxxPDF_Core_Type_Numeric($this->getHeight()));
        $dictionary->offsetSet('BitsPerComponent', new LuxxPDF_Core_Type_Numeric($bitsPerComponent));
        $dictionary->offsetSet('DecodeParms', $decodeParameters);
        $dictionary->offsetSet('Filter', new LuxxPDF_Core_Type_Name('FlateDecode', true));

        if (is_array($this->_transparency) && count($this->_transparency) > 0) {
            $mask = new LuxxPDF_Core_Type_Array();
            foreach ($this->_transparency AS $value) {
                $mask->offsetSet(null, new LuxxPDF_Core_Type_Numeric($value));
            }

            $dictionary->offsetSet('Mask', $mask);
        }

        if (false !== $alphaImageData) {
            $sMask = new self();
            $sMask->_bitsPerComponent = $this->_bitsPerComponent > 8 ? 16 : 8;
            $sMask->_colorSpace = 0;
            $sMask->_width = $this->getWidth();
            $sMask->_height = $this->getHeight();
            $sMask->_imageData = $alphaImageData;

            $sMaskObject = $sMask->toXObject($document)->getIndirectObject();
            $dictionary->offsetSet('SMask', $sMaskObject);
        }

        if ('Indexed' === $colorSpace) {
            $palette = new LuxxPDF_Core_Type_Stream(
                new LuxxPDF_Core_Type_Dictionary([
                    'Filter' => new LuxxPDF_Core_Type_Name('FlateDecode', true)
                ])
            );

            $palette->setStream($this->_palette);
            $paletteObject = $document->createNewObject($palette);

            $colorSpaceArray = new LuxxPDF_Core_Type_Array([
                new LuxxPDF_Core_Type_Name('Indexed', true),
                new LuxxPDF_Core_Type_Name('DeviceRGB', true),
                new LuxxPDF_Core_Type_Numeric(strlen($this->_palette) / 3 - 1),
                $paletteObject
            ]);
            $dictionary->offsetSet('ColorSpace', $colorSpaceArray);

        } else {
            $dictionary->offsetSet('ColorSpace', new LuxxPDF_Core_Type_Name($colorSpace, true));
            if ($colorSpace === 'DeviceCMYK') {
                $dictionary->offsetSet('Decode', new LuxxPDF_Core_Type_Array([
                    new LuxxPDF_Core_Type_Numeric(1),
                    new LuxxPDF_Core_Type_Numeric(0),
                    new LuxxPDF_Core_Type_Numeric(1),
                    new LuxxPDF_Core_Type_Numeric(0),
                    new LuxxPDF_Core_Type_Numeric(1),
                    new LuxxPDF_Core_Type_Numeric(0)
                ]));
            }
        }

        rewind($colorImageData);
        $stream = new LuxxPDF_Core_Type_Stream($dictionary, stream_get_contents($colorImageData));
        $object = $document->createNewObject($stream);

        if ($colorImageData !== $this->_imageData) {
            fclose($colorImageData);
        }

        return new LuxxPDF_Core_XObject_Image($object);
    }

    /**
     * Extracts the alpha channel from the image data.
     *
     * @param array $decodeParameters
     * @return array
     * @throws LuxxPDF_Core_Filter_Exception
     * @throws LuxxPDF_Exception_NotImplemented
     */
    protected function _extractAlphaChannel($decodeParameters)
    {
        $colorSpace = $this->getColorSpace();

        if ($colorSpace < 3) {
            return [$this->_imageData, false];
        }

        rewind($this->_imageData);

        // palette
        if ($colorSpace === 3) {
            if (is_array($this->_transparency)) {
                return [$this->_imageData, false];
            }

            $colorImageData = gzuncompress(stream_get_contents($this->_imageData));

            $predictor = new LuxxPDF_Core_Filter_Predictor(
                $decodeParameters['Predictor'],
                $decodeParameters['Colors'],
                $decodeParameters['BitsPerComponent'],
                $decodeParameters['Columns']
            );
            $rawImageData = $predictor->decode($colorImageData);

            $bitsPerComponent = $this->getBitsPerComponent();

            /* Normalize to an 8-bits per component version to match entries in tRNS chunk             *
             */
            if ($bitsPerComponent != 8) {
                $output = '';
                $length = $this->getWidth() * $this->getHeight();
                $width = $this->getWidth();

                $max = (1 << $bitsPerComponent) - 1;
                $bits = 0;
                $current = 0;
                $pos = 0;

                for ($i = 0; $i < $length; ++$i) {
                    if (($i % $width) === 0) {
                        $current = 0;
                        $bits = 0;
                    }

                    while ($bits < $bitsPerComponent) {
                        $current = ($current << 8) | ord($rawImageData[$pos++]);
                        $bits += 8;
                    }

                    $remainingBits = $bits - $bitsPerComponent;
                    $value = $current >> $remainingBits;
                    $output .= chr($value < 0 ? 0 : ($value > $max ? $max : $value));
                    $current = $current & ((1 << $remainingBits) - 1);
                    $bits = $remainingBits;
                }

                $rawImageData = $output;
            }

            $alphaImageData = '';
            for ($byteNo = 0, $length = strlen($rawImageData); $byteNo < $length; $byteNo++) {
                $offset = ord($rawImageData[$byteNo]);
                $alphaImageData .= isset($this->_transparency[$offset]) ? $this->_transparency[$offset] : "\xFF";
            }

            $predictor = new LuxxPDF_Core_Filter_Predictor(15, 1, 8, $this->getWidth());
            $alphaImageStream = fopen('php://temp', 'wb+');
            fwrite($alphaImageStream, gzcompress($predictor->encode($alphaImageData)));

            $colorImageStream = $this->_imageData;

            // gray
        } elseif ($colorSpace === 4) {
            $inflateFilter = stream_filter_append(
                $this->_imageData,
                'zlib.inflate',
                STREAM_FILTER_READ,
                ['window' => 15]
            );

            $colorImageStream = fopen('php://temp', 'wb+');
            $colorImageFilter = stream_filter_append(
                $colorImageStream,
                'zlib.deflate',
                STREAM_FILTER_WRITE,
                ['level' => 6, 'window' => 15, 'memory' => 9]
            );

            $alphaImageStream = fopen('php://temp', 'wb+');
            $alphaImageFilter = stream_filter_append(
                $alphaImageStream,
                'zlib.deflate',
                STREAM_FILTER_WRITE,
                ['level' => 6, 'window' => 15, 'memory' => 9]
            );

            $length = 2 * $this->getWidth();

            $byteSize = abs($this->_bitsPerComponent / 8);

            $colorImageBuffer = $alphaImageBuffer = '';
            for ($i = 0, $h = $this->getHeight(); $i < $h; $i++) {
                $offset = ($length + 1) * $i;
                $lineEnd = $offset + $length;

                $predictor = fgetc($this->_imageData);
                $colorImageBuffer .= $predictor;
                $alphaImageBuffer .= $predictor;

                $offset++;
                for (; $offset < $lineEnd; $offset += 2) {
                    $colorImageBuffer .= fread($this->_imageData, $byteSize);
                    $alphaImageBuffer .= fread($this->_imageData, $byteSize);
                }

                if (strlen($colorImageBuffer) > 4000) {
                    fwrite($colorImageStream, $colorImageBuffer);
                    fwrite($alphaImageStream, $alphaImageBuffer);
                    $colorImageBuffer = $alphaImageBuffer = '';
                }
            }

            if ($colorImageBuffer != '') {
                fwrite($colorImageStream, $colorImageBuffer);
                fwrite($alphaImageStream, $alphaImageBuffer);
            }

            stream_filter_remove($colorImageFilter);
            stream_filter_remove($alphaImageFilter);
            stream_filter_remove($inflateFilter);
            // rgb
        } elseif ($colorSpace === 6) {
            $inflateFilter = stream_filter_append(
                $this->_imageData,
                'zlib.inflate',
                STREAM_FILTER_READ,
                ['window' => 15]
            );

            $colorImageStream = fopen('php://temp', 'wb+');
            $colorImageFilter = stream_filter_append(
                $colorImageStream,
                'zlib.deflate',
                STREAM_FILTER_WRITE,
                ['level' => 6, 'window' => 15, 'memory' => 9]
            );

            $alphaImageStream = fopen('php://temp', 'wb+');
            $alphaImageFilter = stream_filter_append(
                $alphaImageStream,
                'zlib.deflate',
                STREAM_FILTER_WRITE,
                ['level' => 6, 'window' => 15, 'memory' => 9]
            );

            $length = 4 * $this->getWidth();

            $byteSize = $this->_bitsPerComponent / 8;

            $colorImageBuffer = $alphaImageBuffer = '';
            for ($i = 0, $h = $this->getHeight(); $i < $h; $i++) {
                $offset = ($length + 1) * $i;
                $lineEnd = $offset + $length;

                $predictor = fgetc($this->_imageData);
                $colorImageBuffer .= $predictor;
                $alphaImageBuffer .= $predictor;

                $offset++;
                for (; $offset < $lineEnd; $offset += 4) {
                    $colorImageBuffer .= fread($this->_imageData, 3 * $byteSize);
                    $alphaImageBuffer .= fread($this->_imageData, $byteSize);
                }

                if (strlen($colorImageBuffer) > 4000) {
                    fwrite($colorImageStream, $colorImageBuffer);
                    fwrite($alphaImageStream, $alphaImageBuffer);
                    $colorImageBuffer = $alphaImageBuffer = '';
                }
            }

            if ($colorImageBuffer != '') {
                fwrite($colorImageStream, $colorImageBuffer);
                fwrite($alphaImageStream, $alphaImageBuffer);
            }

            stream_filter_remove($colorImageFilter);
            stream_filter_remove($alphaImageFilter);
            stream_filter_remove($inflateFilter);
        }
        unset($imageData);

        return [$colorImageStream, $alphaImageStream];
    }
}