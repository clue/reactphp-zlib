<?php

namespace Clue\Tests\React\Zlib;

use Clue\React\Zlib\Decompressor;

class DecompressorTest extends TestCase
{
    public function testCtorThrowsForInvalidEncoding()
    {
        $this->expectException(PHP_VERSION_ID >= 80000 ? \ValueError::class : \InvalidArgumentException::class);
        new Decompressor(0);
    }

    public function testCtorThrowsForInvalidEncodingAndUnsetsUsedErrorHandler()
    {
        $handler = set_error_handler(function(){});

        restore_error_handler();

        try {
            new Decompressor(0);
        } catch (\ValueError $e) {
            // handle Error to unset Error handler afterwards (PHP >= 8.0)
        } catch (\InvalidArgumentException $e) {
            // handle Error to unset Error handler afterwards (PHP < 8.0)
        }

        $checkHandler = set_error_handler(function(){});
        restore_error_handler();

        $this->assertEquals($handler, $checkHandler);
    }

    public function testCtorRestoresErrorHandlerWhenEncodingIsInvalidType()
    {
        if (PHP_VERSION_ID < 80000) {
            $this->markTestSkipped('Requires PHP 8+ to throw TypeError for invalid type');
        }

        $handler = function () { };
        set_error_handler($handler);

        $error = null;
        try {
            new Decompressor([]);
        } catch (\TypeError $e) {
            $error = $e;
        }

        $current = set_error_handler('var_dump');
        restore_error_handler();
        restore_error_handler();

        $this->assertInstanceOf(\TypeError::class, $error);
        $this->assertSame($handler, $current);
    }
}
