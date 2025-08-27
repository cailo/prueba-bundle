<?php

namespace CoreBundle\Security\Role;

use CoreBundle\Entity\User;

interface RoleProviderInterface
{
    public function getRoles(User $user, array $atributosSaml);
}
