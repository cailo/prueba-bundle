<?php

namespace CoreBundle\Bloque\Tipo;

abstract class BloqueIndicador extends AbstractBloque
{
    public function getZona()
    {
        return 'indicadores';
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
}
