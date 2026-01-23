<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;

class ArchivePaletteFields
{
    public const DEFAULT_CHECKBOX_FIELD = 'addArchivePalette';
    public const DEFAULT_SELECTOR_FIELD = 'archivePalette';
    public const DEFAULT_PALETTE_NAME = 'palettes_legend';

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
            new FieldConfiguration($table, static::DEFAULT_CHECKBOX_FIELD),
            new FieldConfiguration($table, static::DEFAULT_SELECTOR_FIELD),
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