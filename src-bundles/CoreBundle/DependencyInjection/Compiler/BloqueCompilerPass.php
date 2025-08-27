<?php

namespace CoreBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class BloqueCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $serviceManager = 'CoreBundle\Bloque\BloqueManager';
        $serviceTag = 'bloque';

        if (!$container->hasDefinition($serviceManager)) {
            return;
        }

        $definition = $container->getDefinition($serviceManager);

        $taggedServices = $container->findTaggedServiceIds($serviceTag);

        foreach ($taggedServices as $id => $attributes) {
            $definition->addMethodCall('addBloque', array(new Reference($id), $id));
        }
    }
}
