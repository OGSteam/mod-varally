<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../tag.php';

final class TagTest extends TestCase
{
    public function testRemovesSurroundingSeparatorsWithoutChangingInternalOnes(): void
    {
        $tag = ';A;B;';
        check_tag($tag);
        self::assertSame('A;B', $tag);
    }
}
