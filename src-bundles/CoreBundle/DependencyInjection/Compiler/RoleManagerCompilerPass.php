<?php

namespace CoreBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class RoleManagerCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container)
    {
        $serviceManager = 'CoreBundle\Security\Role\SamlRoleManager';
        $serviceTag = 'huarpe.role.provider';

        if (!$container->hasDefinition($serviceManager)) {
            return;
        }

        $definition = $container->getDefinition($serviceManager);

        $taggedServices = $container->findTaggedServiceIds($serviceTag);

        foreach ($taggedServices as $id => $attributes) {
            $definition->addMethodCall('addRoleProvider', array(new Reference($id), $id));
        }
    }
}
