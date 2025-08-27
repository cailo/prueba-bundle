<?php

namespace CoreBundle\Bloque\Tipo;

use Twig\Environment;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Bundle\FrameworkBundle\Routing\Router;

abstract class AbstractBloque implements BloqueInterface
{
    protected $twig;

    protected $securityToken;

    protected $securityAutorization;

    protected $router;

    protected $link = null;



    public function setSecurityToken(TokenStorageInterface $securityToken)
    {
        $this->securityToken = $securityToken;
    }

    public function setSecurityAutorization(AuthorizationCheckerInterface $securityAutorization)
    {
        $this->securityAutorization = $securityAutorization;
    }

    public function getSecurityToken(): TokenStorageInterface
    {
        return $this->securityToken;
    }

    public function getSecurityAutorization()
    {
        return $this->securityAutorization;
    }

    public function setTwig(Environment $twig)
    {
        $this->twig = $twig;
    }

    
    public function getTwig(): Environment
    {
        return $this->twig;
    }

    public function getRouter()
    {
        return $this->router;
    }

    public function setRouter(Router $router)
    {
        $this->router = $router;
    }

    public function generateUrl($route, $params = array())
    {
        return $this->getRouter()->generate($route, $params);
    }

    public function getUser()
    {
        return $this->getSecurityToken()->getToken()->getUser();
    }

    public function getResponse()
    {
        return $this->renderResponse('@Core/Bloque/bloque_indicador.html.twig', array(
            'nombre' => $this->getNombre(),
            'info' => $this->getInfo(),
            'extra' => $this->getExtraInfo(),
            'icono' => $this->getIcono(),
            'link' => $this->getLink(),
        ));
    }

    public function isVisibleForUser($user, array $samlAtributos)
    {
        return $this->getSecurityAutorization()->isGranted($this->getRolesRequeridos());
    }

    public function getRolesRequeridos()
    {
        return 'ROLE_USER';
    }

    abstract public function getNombre();

    abstract public function getInfo();

    public function getExtraInfo()
    {
        return '';
    }

    public function getIcono()
    {
        return null;
    }

    public function setLink($link)
    {
        $this->link = $link;
    }

    public function getLink()
    {
        return $this->link;
    }

    protected function renderResponse($template, $parameters)
    {
        $response = new Response();

        $response->setContent($this->getTwig()->render($template, $parameters));

        return $response;
    }
}
