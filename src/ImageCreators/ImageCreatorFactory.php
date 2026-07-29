<?php

namespace Sobhanlori\Steganography\ImageCreators;

class ImageCreatorFactory
{
    const JPEG = 'jpeg';
    const JPG = 'jpg';
    const PNG = 'png';

    /**
     * @param string $extension
     * @return ImageCreatorInterface
     */
    public function createImageCreator(string $extension) : ImageCreatorInterface
    {
        $creator = match ($extension) {
            self::JPEG => new JpegCreator(),
            self::JPG => new JpegCreator(),
            self::PNG => new PngCreator(),
            default => throw new \InvalidArgumentException("Unsupported image extension: $extension"),
        };

        return $creator;
    }
}