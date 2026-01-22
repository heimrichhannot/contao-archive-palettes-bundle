<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;

readonly class ArchivePaletteFieldsConfiguration
{
    public function __construct(
        public string                $table,
        public string                $childTable,
        public DcaFieldConfiguration $checkbox,
        public DcaFieldConfiguration $selector,
    ) {}

    public function configureCheckboxField(callable $callback): void
    {
        $callback($this->checkbox);
    }

    public function configureSelectorField(callable $callback): void
    {
        $callback($this->selector);
    }
}