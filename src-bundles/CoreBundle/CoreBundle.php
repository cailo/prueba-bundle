<?php

namespace CoreBundle;

use CoreBundle\DependencyInjection\Compiler\BloqueCompilerPass;
use CoreBundle\DependencyInjection\Compiler\RoleManagerCompilerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class CoreBundle extends Bundle
{
    public function build(ContainerBuilder $container)
    {
        parent::build($container);

        $container->addCompilerPass(new RoleManagerCompilerPass());

        $container->addCompilerPass(new BloqueCompilerPass());
    }
}
