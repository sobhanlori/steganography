<?php

namespace Sobhanlori\Steganography\ImageCreators;

class PngCreator implements ImageCreatorInterface
{
    /**
     * @param string $name
     * @return \GdImage
     */
    public function create(string $name) : \GdImage
    {
        return imagecreatefrompng($name);
    }
}
