<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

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

    /**
     * @return array<string, string>
     */
    public static function getRegistrations(): array
    {
        return self::$tables;
    }
}