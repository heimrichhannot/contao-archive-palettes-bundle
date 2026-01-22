<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;

class ArchivePaletteChild
{
    private static $tables = [];

    public static function register(
        string $table,
        string $parentTable,
    ): void
    {
        self::$tables[$table] = $parentTable;
    }

    public static function getRegistrations(): array
    {
        return self::$tables;
    }
}