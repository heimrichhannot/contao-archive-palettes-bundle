<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;

class ArchivePaletteFields
{
    private static $parentTables = [];
    private static $childTables = [];

    public static function register(
        string $table,
        string $childTable,
    ): ArchivePaletteFieldsConfiguration
    {
        $config = new ArchivePaletteFieldsConfiguration(
            $table,
            $childTable,
            new DcaFieldConfiguration($table),
            new DcaFieldConfiguration($table),
        );
        self::$parentTables[$table] = $config;
        self::$childTables[$childTable] = $table;
        return $config;
    }

    /**
     * @return array<ArchivePaletteFieldsConfiguration>
     */
    public static function getRegistrations(): array
    {
        return self::$parentTables;
    }

    public static function getParentTable(string $childTable): ?string
    {
        return self::$childTables[$childTable] ?? null;
    }
}