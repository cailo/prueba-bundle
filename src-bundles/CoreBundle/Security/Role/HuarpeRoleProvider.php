<?php

namespace CoreBundle\Security\Role;

use CoreBundle\Entity\User;

class HuarpeRoleProvider implements RoleProviderInterface
{
    public function getRoles(User $user, array $atributosSaml)
    {
        $roles = array('ROLE_USER');

        return $roles;
    }
}
