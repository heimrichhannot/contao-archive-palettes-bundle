<?php

namespace HeimrichHannot\ArchivePalettesBundle\EventListener;

use Contao\DataContainer;
use HeimrichHannot\ArchivePalettesBundle\Dca\ArchivePaletteFields;
use HeimrichHannot\UtilsBundle\Util\Utils;
use Symfony\Component\HttpFoundation\RequestStack;

class ConfigOnLoadListener
{
    public function __construct(
        private readonly Utils $utils,
        private readonly RequestStack $requestStack,
    ) {}

    public function __invoke(?DataContainer $dc): void
    {
        if ('edit' !== $this->requestStack->getCurrentRequest()?->query->get('act') || !$dc?->id) {
            return;
        }

        $parent = ArchivePaletteFields::getParentTable($dc->table) ?? null;
        if (null === $parent) {
            return;
        }

        $config = ArchivePaletteFields::getRegistrations()[$parent] ?? null;
        if (null === $config) {
            return;
        }

        $dca = &$GLOBALS['TL_DCA'][$dc->table];
        $archive = $this->utils->model()->findModelInstanceByPk($parent, $dc->getCurrentRecord()['pid']);
        if (null === $archive || !$archive->{$config->checkbox->fieldName}) {
            return;
        }
        $paletteName = $archive->{$config->selector->fieldName} ?? null;
        if (!$paletteName || !isset($dca['palettes'][$paletteName])) {
            return;
        }

        $dca['palettes']['default'] = $dca['palettes'][$paletteName];
    }
}