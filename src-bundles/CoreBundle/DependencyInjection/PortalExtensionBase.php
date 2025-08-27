<?php

namespace CoreBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

abstract class PortalExtensionBase extends Extension implements PrependExtensionInterface
{
    public function prepend(ContainerBuilder $container)
    {
        $reflector = new \ReflectionObject($this);
        $loader = new Loader\YamlFileLoader($container, new FileLocator(dirname($reflector->getFilename()).'/../Resources/config'));

        try {
            $loader->load('menu.yml');
        } catch (\InvalidArgumentException $e) {
        }
    }
}
