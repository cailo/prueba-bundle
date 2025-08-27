<?php

namespace CoreBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class CoreController extends AbstractController
{
    /**
    * @var TokenStorageInterface
    */
    protected $token; 
    
    public function indexAction()
    {
        return $this->render('@Core/index.html.twig');
    }
    
    protected function getToken()
    {
        if (!$this->container->has('security.token_storage')) {
            throw new \LogicException('The SecurityBundle is not registered in your application. Try running "composer require symfony/security-bundle".');
        }

        if (!isset($this->token)) {
            $this->token = $this->container->get('security.token_storage')->getToken();
        }
        
        return $this->token;
    }

}
