<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

readonly class ArchivePaletteFieldsConfiguration
{
    public function __construct(
        public string             $table,
        public string             $childTable,
        public FieldConfiguration $checkbox,
        public FieldConfiguration $selector,
    ) {}

    public function configureCheckboxField(callable $callback): self
    {
        $callback($this->checkbox);
        return $this;
    }

    public function configureSelectorField(callable $callback): self
    {
        $callback($this->selector);
        return $this;
    }
}