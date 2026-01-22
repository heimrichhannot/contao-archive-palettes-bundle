<?php

/*
 * Copyright (c) 2023 Heimrich & Hannot GmbH
 *
 * @license LGPL-3.0-or-later
 */

namespace HeimrichHannot\ArchivePalettesBundle;

use HeimrichHannot\ArchivePalettesBundle\DependencyInjection\Configuration;
use HeimrichHannot\ArchivePalettesBundle\DependencyInjection\HeimrichHannotArchivePalettesExtension;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class HeimrichHannotArchivePalettesBundle extends AbstractBundle
{
    public const ALIAS = 'huh_archive_palettes';

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.yaml');
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->import();
    }


    public function getContainerExtension(): ?\Symfony\Component\DependencyInjection\Extension\ExtensionInterface
    {
        return new HeimrichHannotArchivePalettesExtension();
    }
}
