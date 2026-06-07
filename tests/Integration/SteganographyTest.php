<?php

namespace Sobhanlori\Steganography\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Sobhanlori\Steganography\Steganography;

class SteganographyTest extends TestCase
{
    public function test_can_hide_and_extract_data(): void
    {
        $text = 'Test text!';
        $outputPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'secret-image.png';
        $name = __DIR__ . '/fixtures/dummy-image.png';
        $steganography = new Steganography();
        $steganography->conceal($name, $text)->save($outputPath);

        $revealedText = $steganography->reveal($outputPath);

        $this->assertSame($text, $revealedText);

        unlink($outputPath);
    }
}