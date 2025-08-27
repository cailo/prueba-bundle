<?php

namespace CoreBundle\Security\User;

use CoreBundle\Entity\User;
use CoreBundle\Security\Role\SamlRoleManager;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class SimpleSamlUserProvider implements UserProviderInterface
{
    protected $roleProvider;
    protected $legajoCampo;

    public function __construct(SamlRoleManager $roleProvider, string $legajoCampo)
    {
        $this->roleProvider = $roleProvider;
        $this->legajoCampo = $legajoCampo;
    }

    public function loadUserByUsername($username)
    {
        $user = $this->createOrRetrieveUser($username);
        $roles = $this->roleProvider->getRoles($user);
        $user->setRoles($roles);

        return $user;
    }

    public function refreshUser(UserInterface $user)
    {
        return $user;
    }

    public function supportsClass($class)
    {
        return true;
    }

    protected function createOrRetrieveUser($username)
    {
        $user = null;
        if (!$user) {
            $user = new User($username, array('ROLE_USER'));
            if (method_exists($user, 'setLegajoField') && isset($this->legajoCampo)) {
                $user->setLegajoField($this->legajoCampo);
            }
        }

        return $user;
    }
}
