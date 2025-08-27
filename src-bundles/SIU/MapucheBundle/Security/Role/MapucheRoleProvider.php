<?php

namespace SIU\MapucheBundle\Security\Role;

use CoreBundle\Entity\User;
use CoreBundle\Security\Role\RoleProviderInterface;

class MapucheRoleProvider implements RoleProviderInterface
{
    public function getRoles(User $user, array $atributosSaml)
    {
        $roles = array();
        if (isset($atributosSaml['employeeNumber'])) {
            $roles[] = 'ROLE_EMPLEADO';
        }

        return $roles;
    }
}
