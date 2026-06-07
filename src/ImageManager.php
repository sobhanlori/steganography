<?php

namespace Sobhanlori\Steganography;

use Sobhanlori\Steganography\ImageCreators\ImageCreatorFactory;


class ImageManager
{
    private ImageCreatorFactory $imageCreatorFactory;

    private \GdImage $image;

    public int $imageWidth;

    public int $imageHeight;

    public function __construct()
    {
        $this->imageCreatorFactory = new ImageCreatorFactory();
    }

    /**
     * @param $name
     * @param $extension
     * @return void
     */
    public function init($name, $extension)
    {
        $this->image = $this->imageCreatorFactory->createImageCreator($extension)->create($name);
        $this->imageWidth = imagesx($this->image);
        $this->imageHeight = imagesy($this->image);
    }

    /**
     * @param string $bits
     * @param int $x
     * @param int $y
     * @return void
     */
    public function storeBits(string $bits, int $x, int $y)
    {
        $rgb = imagecolorat($this->image, $x, $y);

        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        if (isset($bits[0]))
            $r = $bits[0] == '0' ? $r & 0xFE : $r | 1;

        if (isset($bits[1]))
            $g = $bits[1] == '0' ? $g & 0xFE : $g | 1;

        if (isset($bits[2]))
            $b = $bits[2] == '0' ? $b & 0xFE : $b | 1;

        $newColor = imagecolorallocate($this->image, $r, $g, $b);

        imagesetpixel($this->image, $x, $y, $newColor);
    }

    /**
     * @param $index
     * @return string
     */
    public function readBits($index)
    {
        $x = $index % $this->imageWidth;
        $y = floor($index / $this->imageWidth);

        $rgb = imagecolorat($this->image, $x, $y);

        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $rLsb = substr(decbin($r), -1, 1);
        $gLsb = substr(decbin($g), -1, 1);
        $bLsb = substr(decbin($b), -1, 1);
        $bits = $rLsb . $gLsb . $bLsb;

        return $bits;
    }

    /**
     * @param string $name
     * @return bool
     */
    public function save(string $name)
    {
        if (!str_ends_with($name, '.png')) {
            $name = preg_replace('/\.\w+$/', '', $name) . '.png';
        }

        $result = imagepng($this->image, $name);
        $this->destroy();
        return $result;
    }

    /**
     * @param $name
     * @return void
     */
    public function download($name='stg-image.png')
    {
        if (!str_ends_with($name, '.png')) {
            $name = preg_replace('/\.\w+$/', '', $name) . '.png';
        }

        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename='.$name);
        header('Cache-Control: no-cache');
        imagepng($this->image);
        $this->destroy();
        exit;
    }

    /**
     * @return void
     */
    public function destroy()
    {
        imagedestroy($this->image);
    }
}
