<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../functions.php';

if (!defined('TABLE_USER_BUILDING')) {
    define('TABLE_USER_BUILDING', 'ogspy_user_building');
}

final class PlanetCountTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['db'], $GLOBALS['user_data']);
    }

    public function testPlanetCountHasMinimumOfOne(): void
    {
        $GLOBALS['db'] = new OgscalcCountDatabase(0);
        $GLOBALS['user_data'] = ['user_id' => 42];

        self::assertSame(1, ogscalc_find_nb_planete_user_real(42));
        self::assertStringContainsString('user_id = 42', $GLOBALS['db']->query);
    }

    public function testMoonCountReturnsDatabaseCount(): void
    {
        $GLOBALS['db'] = new OgscalcCountDatabase(3);
        $GLOBALS['user_data'] = ['user_id' => 42];

        self::assertSame(3, ogscalc_find_nb_moon_user(42));
        self::assertStringContainsString('planet_id > 199', $GLOBALS['db']->query);
    }
}

final class OgscalcCountDatabase
{
    public string $query = '';

    public function __construct(private readonly int $count)
    {
    }

    public function sql_query(string $query): string
    {
        return $this->query = $query;
    }

    public function sql_numrows(string $result): int
    {
        return $this->count;
    }
}
