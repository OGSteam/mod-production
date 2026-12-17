<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../core/PlanetSlots.php';

final class PlanetSlotsTest extends TestCase
{
    public function testPlanetSlotsSkipMoonsAndKeepObjectIds(): void
    {
        [$slots, $ids] = productionPlanetSlots([
            42 => ['type' => 'planet', 'name' => 'Terre'],
            43 => ['type' => 'moon', 'name' => 'Lune'],
            99 => ['type' => 'planet', 'name' => 'Mars'],
        ]);

        self::assertSame([101 => 42, 102 => 99], $ids);
        self::assertSame('Terre', $slots[101]['planet_name']);
        self::assertSame('Mars', $slots[102]['planet_name']);
        self::assertArrayNotHasKey(103, $slots);
    }
}
