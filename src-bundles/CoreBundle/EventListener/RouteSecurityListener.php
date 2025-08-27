<?php

namespace CoreBundle\EventListener;

use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Router;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class RouteSecurityListener
{
    protected $router;

    protected $securityAutorization;

    public function __construct(Router $router, AuthorizationCheckerInterface $securityAutorization)
    {
        $this->router = $router;
        $this->securityAutorization = $securityAutorization;
    }

    public function onKernelController(ControllerEvent $event)
    {
        $routeName = $event->getRequest()->get('_route');
        if (!$routeName) {
            return;
        }

        $route = $this->router->getRouteCollection()->get($routeName);
        if ($route != null) {
            $options = $route->getOptions();
            if (!empty($options['roles']) && !$this->isGranted($options['roles'])) {
                throw new AccessDeniedHttpException();
            }
        }
    }
    
    private function isGranted($roles)
    {
        $granted = true;

        if (count($roles) < 1){
            return $granted;
        }

        foreach ($roles as $role) {
            $granted = $granted && $this->securityAutorization->isGranted($role);
        }

        return $granted;
    }
}
