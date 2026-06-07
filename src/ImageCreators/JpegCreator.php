<?php

namespace Sobhanlori\Steganography\ImageCreators;

class JpegCreator implements ImageCreatorInterface
{
    /**
     * @param string $name
     * @return \GdImage
     */
    public function create(string $name) : \GdImage
    {
        return imagecreatefromjpeg($name);
    }
}
