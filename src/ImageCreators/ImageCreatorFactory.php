<?php

namespace Sobhanlori\Steganography\ImageCreators;

class ImageCreatorFactory
{
    /**
     * @param string $extension
     * @return ImageCreatorInterface
     */
    public function createImageCreator(string $extension) : ImageCreatorInterface
    {
        $creator = match ($extension) {
            'jpeg' => new JpegCreator(),
            'jpg' => new JpegCreator(),
            'png' => new PngCreator(),
            default => throw new \InvalidArgumentException("Unsupported image extension: $extension"),
        };

        return $creator;
    }
}
