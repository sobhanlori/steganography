<?php

namespace Sobhanlori\Steganography\ImageCreators;

interface ImageCreatorInterface
{
    /**
     * @param string $name
     * @return \GdImage
     */
    public function create(string $name) : \GdImage;
}
