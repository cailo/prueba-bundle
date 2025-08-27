<?php

namespace CoreBundle\Bloque\Tipo;

abstract class BloqueSecundario extends AbstractBloque
{

    public function getZona()
    {
        return 'secundario';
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
