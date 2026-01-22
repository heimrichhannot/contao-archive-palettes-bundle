<?php

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;

return static function (DefinitionConfigurator $definition): void {
    $definition->rootNode()
        ->children()
        ->arrayNode('tables')
        ->useAttributeAsKey('name')
        ->info('The tables that should be extended with the archive palette.')
        ->example('tl_news')
        ->arrayPrototype()
        ->children()
        ->scalarNode('parent')
        ->isRequired()
        ->info('The parent (archive) table.')
        ->example('tl_news_archive')
        ->end()
        ->scalarNode('palette_parent')
        ->isRequired()
        ->info('A field or a parent where the should be added after.')
        ->end()
        ->end()
        ->end()
        ->end()
        ->end();
};