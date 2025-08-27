<?php

namespace CoreBundle\Routing;

use Symfony\Component\Config\Loader\Loader;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\DependencyInjection\ContainerInterface;

class HuarpeLoader extends Loader
{
    protected $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function load($resource, $type = null)
    {
        $collection = new RouteCollection();
        $type = 'yaml';

        $bundles = $this->container->getParameter('kernel.bundles');
        foreach ($bundles as $id => $bundle) {
            if (in_array('CoreBundle\HuarpeBundleInterface', class_implements($bundle))) {
                $resource = "@$id/Resources/config/routing.yml";
                $importedRoutes = $this->import($resource, $type);
                $collection->addCollection($importedRoutes);
            }
        }

        return $collection;
    }

    public function supports($resource, $type = null)
    {
        return  'huarpe_routes' === $type;
    }
}
