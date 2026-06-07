<?php

namespace Sobhanlori\Steganography;

class BinaryConvertor
{
    /**
     * @param int $value
     * @param $length
     * @return string
     */
    public static function toBinary(int $value, $length) : string
    {
        $bits  = str_pad(
            decbin($value),
            $length,
            '0',
            STR_PAD_LEFT
        );

        return $bits;
    }
}
