<?php

namespace HeimrichHannot\ArchivePalettesBundle\Dca;

use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;

class FieldConfiguration extends DcaFieldConfiguration
{
    public function __construct(
        string        $table,
        public string $fieldName,
    )
    {
        parent::__construct($table);
    }

    public function setFieldName(string $fieldName): FieldConfiguration
    {
        $this->fieldName = $fieldName;
        return $this;
    }
}