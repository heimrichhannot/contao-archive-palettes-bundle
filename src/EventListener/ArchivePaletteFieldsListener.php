<?php

namespace HeimrichHannot\ArchivePalettesBundle\EventListener;

use Contao\Controller;
use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\DataContainer;
use HeimrichHannot\ArchivePalettesBundle\Dca\ArchivePaletteChild;
use HeimrichHannot\ArchivePalettesBundle\Dca\ArchivePaletteFields;
use HeimrichHannot\ArchivePalettesBundle\Dca\ArchivePaletteFieldsConfiguration;
use HeimrichHannot\UtilsBundle\Dca\DcaFieldConfiguration;
use HeimrichHannot\UtilsBundle\Util\Utils;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class ArchivePaletteFieldsListener
{
    public function __construct(
        private TranslatorInterface $translator,
        private Utils $utils,
    ) {
    }

    #[AsHook('loadDataContainer')]
    public function onLoadDataContainer(string $table): void
    {
        $config = ArchivePaletteFields::getRegistrations()[$table] ?? null;
        if (null !== $config) {
            $this->setupParentTable($config, $table);
        }

        $parentTable = ArchivePaletteChild::getRegistrations()[$table] ?? null;
        if (null !== $parentTable) {
            $this->setupChildTable($table, $parentTable);
        }
    }

    private function applyFieldAdjustments(array $field, DcaFieldConfiguration $configuration): array
    {
        if ($configuration->isFilter()) {
            $field['filter'] = true;
        }

        if ($configuration->isSearch()) {
            $field['search'] = true;
        }

        if ($configuration->isExclude()) {
            $field['exclude'] = true;
        }

        if ($configuration->isSorting()) {
            $field['sorting'] = true;
        }

        if (null !== $configuration->getFlag()) {
            $field['flag'] = $configuration->getFlag();
        }

        if (!empty($configuration->getEval())) {
            $field['eval'] = \array_merge($field['eval'] ?? [], $configuration->getEval());
        }

        return $field;
    }

    public function setupParentTable(ArchivePaletteFieldsConfiguration $config, string $table): void
    {
        Controller::loadDataContainer($config->childTable);

        $options = array_keys($GLOBALS['TL_DCA'][$config->childTable]['palettes'] ?? []);
        $options = array_combine($options, $options);

        unset($options['__selector__']);
        unset($options['default']);

        if ('tl_news' === $config->childTable) {
            unset($options['internal']);
            unset($options['article']);
            unset($options['external']);
        }

        $dca = &$GLOBALS['TL_DCA'][$table];
        $dca['fields'][$config->checkbox->fieldName] = $this->applyFieldAdjustments(
            [
                'label' => &$GLOBALS['TL_LANG']['MSC']['archivePalettesBundle']['addArchivePalette'],
                'exclude' => true,
                'inputType' => 'checkbox',
                'eval' => [
                    'tl_class' => 'w50',
                    'submitOnChange' => true,
                ],
                'sql' => "char(1) NOT NULL default ''",
            ],
            $config->checkbox,
        );
        $dca['fields'][$config->selector->fieldName] = $this->applyFieldAdjustments(
            [
                'label' => &$GLOBALS['TL_LANG']['MSC']['archivePalettesBundle']['archivePalette'],
                'exclude' => true,
                'filter' => true,
                'inputType' => 'select',
                'options' => $options,
                'eval' => [
                    'tl_class' => 'w50',
                    'mandatory' => true,
                    'includeBlankOption' => true,
                ],
                'sql' => "varchar(64) NOT NULL default ''",
            ],
            $config->selector,
        );

        // add the palettes
        $dca['palettes']['__selector__'][] = $config->checkbox->fieldName;
        $dca['subpalettes'][$config->checkbox->fieldName] = $config->selector->fieldName;

        // add translations
        $GLOBALS['TL_LANG'][$table]['archive_palettes_legend'] = $this->translator->trans(
            'MSC.archivePalettesBundle.archive_palettes_legend',
            domain: 'contao_default'
        );
    }

    private function setupChildTable(string $table, string $parentTable): void
    {
        $GLOBALS['TL_DCA'][$table]['config']['onpalette_callback'][] = [self::class, 'onConfigPaletteListener'];
    }

    public function onConfigPaletteListener(string $palette, DataContainer $dc): string
    {
        $parent = ArchivePaletteFields::getParentTable($dc->table) ?? null;
        if (null === $parent) {
            return $palette;
        }

        /** @var ArchivePaletteFieldsConfiguration|null $config */
        $config = ArchivePaletteFields::getRegistrations()[$parent] ?? null;
        if (null === $config) {
            return $palette;
        }

        $dca = &$GLOBALS['TL_DCA'][$dc->table];
        $archive = $this->utils->model()->findModelInstanceByPk($parent, $dc->getCurrentRecord()['pid']);
        if (null === $archive || !$archive->{$config->checkbox->fieldName}) {
            return $palette;
        }
        $paletteName = $archive->{$config->selector->fieldName} ?? null;
        if (!$paletteName || !isset($dca['palettes'][$paletteName])) {
            return $palette;
        }

        return $dca['palettes'][$paletteName];
    }
}
