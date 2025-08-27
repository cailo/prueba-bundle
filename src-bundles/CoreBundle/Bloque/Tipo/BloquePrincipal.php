<?php

namespace CoreBundle\Bloque\Tipo;

abstract class BloquePrincipal extends AbstractBloque
{
    public function getZona()
    {
        return 'principal';
    }

    public function getRolesRequeridos()
    {
        return 'ROLE_USER';
    }

    public function getExtraInfo()
    {
        return '';
    }

    public function getIcono()
    {
        return null;
    }
}
