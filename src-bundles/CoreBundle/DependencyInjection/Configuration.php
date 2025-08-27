<?php

namespace CoreBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files.
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html#cookbook-bundles-extension-config-class}
 */
class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritdoc}
     */
    public function getConfigTreeBuilder()
    {
        $treeBuilder = new TreeBuilder('core');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->arrayNode('menu')
                ->useAttributeAsKey('menu')
                ->prototype('array')
                    ->children()
                        ->arrayNode('items')
                            ->prototype('array')
                                ->children()
                                    ->scalarNode('route')->end()
                                    ->arrayNode('routeParameters')->prototype('scalar')->end()->end()
                                    ->integerNode('orden')->defaultValue(10)->end()
                                    ->arrayNode('roles')->prototype('scalar')->end()->end()
                                    ->scalarNode('uri')->end()
                                    ->scalarNode('label')->end()
                                    ->arrayNode('link')->useAttributeAsKey('link')->prototype('scalar')->end()->end()
                                    ->booleanNode('ajax')->defaultTrue()->end()
                                    ->scalarNode('target')->end()
                                    ->arrayNode('extras')
                                        ->children()
                                            ->arrayNode('routes')
                                                ->prototype('scalar')
                                                ->end()
                                            ->end()
                                        ->end()
                                    ->end()
                                    ->scalarNode('icon')->end()
                                    ->arrayNode('children')
                                        ->prototype('array')
                                            ->children()
                                                ->scalarNode('route')->end()
                                                ->arrayNode('routeParameters')
                                                    ->prototype('scalar')
                                                    ->end()
                                                ->end()
                                                ->integerNode('orden')
                                                    ->defaultValue(10)
                                                ->end()
                                                ->arrayNode('roles')
                                                    ->prototype('scalar')
                                                    ->end()
                                                ->end()
                                                ->scalarNode('uri')->end()
                                                ->scalarNode('label')->end()
                                                ->arrayNode('link')
                                                    ->useAttributeAsKey('link')
                                                    ->prototype('scalar')
                                                    ->end()
                                                ->end()
                                                ->booleanNode('ajax')->defaultTrue()->end()
                                                ->scalarNode('target')->end()
                                                ->arrayNode('extras')
                                                    ->children()
                                                        ->arrayNode('routes')
                                                            ->prototype('scalar')
                                                            ->end()
                                                        ->end()
                                                    ->end()
                                                ->end()
                                                ->scalarNode('icon')->end()
                                                ->arrayNode('children')
                                                    ->prototype('array')
                                                        ->children()
                                                            ->scalarNode('route')->end()
                                                            ->arrayNode('routeParameters')
                                                                ->prototype('scalar')
                                                                ->end()
                                                            ->end()
                                                            ->integerNode('orden')
                                                                ->defaultValue(10)
                                                            ->end()
                                                            ->arrayNode('roles')
                                                                ->prototype('scalar')
                                                                ->end()
                                                            ->end()
                                                            ->scalarNode('uri')->end()
                                                            ->scalarNode('label')->end()
                                                            ->arrayNode('link')
                                                                ->useAttributeAsKey('link')
                                                                ->prototype('scalar')
                                                                ->end()
                                                            ->end()
                                                            ->booleanNode('ajax')->defaultTrue()->end()
                                                            ->scalarNode('target')->end()
                                                            ->arrayNode('extras')
                                                                ->children()
                                                                    ->arrayNode('routes')
                                                                        ->prototype('scalar')
                                                                        ->end()
                                                                    ->end()
                                                                ->end()
                                                            ->end()
                                                        ->end()
                                                    ->end()
                                                ->end()
                                            ->end()
                                        ->end()
                                    ->end()
                                ->end()
                            ->end()
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
