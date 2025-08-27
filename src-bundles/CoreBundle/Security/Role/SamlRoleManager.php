<?php

namespace CoreBundle\Security\Role;

use CoreBundle\Entity\User;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use OneLogin\Saml2\Auth;

class SamlRoleManager
{
    protected $authSaml;
    protected $session;
    protected $roleProviders;

    public function __construct(Auth $auth, SessionInterface $session)
    {
        $this->authSaml = $auth;
        $this->session = $session;
        $this->roleProviders = array();
    }

    public function addRoleProvider(RoleProviderInterface $roleProvider)
    {
        $this->roleProviders[] = $roleProvider;
    }

    public function getRoles(User $user)
    {
        if ($this->session->has('roles')) {
            return $this->session->get('roles');
        }

        $roles = [];
        foreach ($this->roleProviders as $roleProvider) {
            $roles = array_merge($roles, $roleProvider->getRoles($user, $this->authSaml->getAttributes()));
        }

        $this->session->set('roles', $roles);

        return $roles;
    }
}
