<?php

namespace Sobhanlori\Steganography;

class Steganography
{
    const CHAR_BITS = 7;

    const META_INFO_PX = 4;

    const BIT_PER_PX = 3;

    private ImageManager $imageManager;

    const VALID_EXTENSIONS = ['png', 'jpg', 'jpeg'];

    private static int $textMaxLen;

    private string $text;

    private string $extension;

    public function __construct()
    {
        self::$textMaxLen = (int) (2 ** (self::META_INFO_PX * self::BIT_PER_PX) / self::CHAR_BITS) -1;
        $this->imageManager = new ImageManager();
    }

    /**
     * @param string $name
     * @param string $text
     * @return ImageManager
     */
    public function conceal(string $name, string $text): ImageManager
    {
        $this->text = trim($text);
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $this->extension = $extension;

        $this->imageManager->init($name, $extension);

        $this->validateInput();

        $binaryText = '';
        foreach (preg_split('//u',$text, -1, PREG_SPLIT_NO_EMPTY) as $char) {
            $binary = BinaryConvertor::toBinary(ord($char), self::CHAR_BITS);
            $binaryText .= $binary;
        }
        $binaryTextLen = strlen($binaryText);

        $this->storeMetaInfo($binaryTextLen);

        $this->storeText($binaryText);

        return $this->imageManager;
    }

    /**
     * @return void
     */
    private function validateInput()
    {
        //make sure there is not any non-ascii characters
        if (preg_match('/[^\x00-\x7F]/', $this->text)) {
            Throw new \InvalidArgumentException('Your text can only contains english characters, numbers and symbols.');
        }

        if (!in_array($this->extension, self::VALID_EXTENSIONS)) {
            Throw new \InvalidArgumentException('Invalid image type');
        }

        if (strlen($this->text) > self::$textMaxLen) {
            Throw new \InvalidArgumentException('Invalid text length. Max length: ' . self::$textMaxLen);
        }

        $imageMaxLength = (int) (($this->imageManager->imageWidth * $this->imageManager->imageHeight - self::META_INFO_PX) * 3 / self::CHAR_BITS);
        if (strlen($this->text) >= $imageMaxLength) {
            Throw new \InvalidArgumentException('Invalid image. Image is too small');
        }

        if (strlen($this->text) == 0) {
            Throw new \InvalidArgumentException('Invalid text input');
        }
    }

    /**
     * @param int $binaryTextLen
     * @return void
     */
    private function storeMetaInfo(int $binaryTextLen)
    {
        $metaInfoBits = BinaryConvertor::toBinary($binaryTextLen, self::META_INFO_PX * self::BIT_PER_PX);

        foreach (str_split($metaInfoBits, self::BIT_PER_PX) as $x => $bits) {
            $this->imageManager->storeBits($bits, $x, 0);
        }
    }

    /**
     * @param string $binaryText
     * @return void
     */
    private function storeText(string $binaryText)
    {
        foreach (str_split($binaryText, self::BIT_PER_PX) as $index => $bits) {
            $pxOffset = self::META_INFO_PX + $index;
            $x = $pxOffset % $this->imageManager->imageWidth;
            $y = floor($pxOffset / $this->imageManager->imageWidth);

            $this->imageManager->storeBits($bits, $x, $y);
        }
    }

    /**
     * @param string $name
     * @return string
     */
    public function reveal(string $name): string
    {
        $extension = pathinfo($name, PATHINFO_EXTENSION);

        $this->imageManager->init($name, $extension);

        $metaInfoBits = '';
        for ($i = 0; $i < self::META_INFO_PX; $i++) {
            $metaInfoBits .= $this->imageManager->readBits($i);
        }

        $textLen = bindec($metaInfoBits);

        $textBits = '';
        $totalPx = $textLen / self::BIT_PER_PX;
        for ($i = self::META_INFO_PX; $i < $totalPx + self::META_INFO_PX; $i++) {
            $textBits .= $this->imageManager->readBits($i);
        }
        if (strlen($textBits) > $textLen) {
            $textBits = substr($textBits, 0, $textLen);
        }

        $text = '';
        foreach (str_split($textBits, self::CHAR_BITS) as $charBits) {
            $text .= chr(bindec($charBits));
        }

        $this->imageManager->destroy();

        return $text;
    }
}
