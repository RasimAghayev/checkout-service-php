<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class IndexTest extends TestCase
{
    public function testEntryPointRespondsWithExactlyOk(): void
    {
        ob_start();
        require dirname(__DIR__) . '/index.php';
        $output = (string) ob_get_clean();

        self::assertSame('OK', $output);
    }
}
