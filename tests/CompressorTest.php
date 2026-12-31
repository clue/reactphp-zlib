<?php

namespace Clue\Tests\React\Zlib;

use Clue\React\Zlib\Compressor;

class CompressorTest extends TestCase
{
    public function testCtorThrowsForInvalidEncoding()
    {
        $this->expectException(PHP_VERSION_ID >= 80000 ? \ValueError::class : \InvalidArgumentException::class);
        new Compressor(0);
    }

    public function testCtorThrowsForInvalidEncodingAndUnsetsUsedErrorHandler()
    {
        $handler = set_error_handler(function(){});

        restore_error_handler();

        try {
            new Compressor(0);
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
            new Compressor([]);
        } catch (\TypeError $e) {
            $error = $e;
        }

        $current = set_error_handler('var_dump');
        restore_error_handler();
        restore_error_handler();

        $this->assertInstanceOf(\TypeError::class, $error);
        $this->assertSame($handler, $current);
    }

    public function testCtorThrowsForInvalidFlushMode()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Argument #3 ($flush) must be one of ZLIB_NO_FLUSH, ZLIB_PARTIAL_FLUSH, ZLIB_SYNC_FLUSH or ZLIB_FULL_FLUSH');
        new Compressor(ZLIB_ENCODING_GZIP, -1, -1);
    }

    public function testCtorThrowsForFinishFlushMode()
    {
        $this->expectException(\InvalidArgumentException::class);
        new Compressor(ZLIB_ENCODING_GZIP, -1, ZLIB_FINISH);
    }
}
