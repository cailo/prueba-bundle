<?php

namespace CoreBundle\Bloque;

use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use CoreBundle\Bloque\Tipo\BloqueInterface;

class BloqueManager
{
    protected $bloques;
    protected $securityToken;
    protected $user;

    public function __construct(TokenStorageInterface $securityToken)
    {
        $this->bloques = array();
        $this->securityToken = $securityToken;
        $this->user = $securityToken->getToken()->getUser();
    }

    public function addBloque(BloqueInterface $bloque, $id)
    {
        $zona = $bloque->getZona();
        $this->bloques[$zona][$id] = $bloque;
    }

    public function setOrden($orden)
    {
        $current = array_fill_keys($orden, true);
        $this->user->setBloques($current + $this->user->getBloques());
    }

    public function setBloqueOculto($bloqueId)
    {
        $bloques = $this->user->getBloques();
        $bloques[$bloqueId] = false;
        $this->user->setBloques($bloques);
    }

    public function getBloques($zona)
    {
        if (isset($this->bloques[$zona])) {
            return $this->bloques[$zona];
        }

        return array();
    }

    public function getVisibles($zona)
    {
        $orden = array_filter($this->user->getBloques());
        $visibles = array_diff_key($this->getBloques($zona), $this->getOcultos($zona));

        return array_replace(array_intersect_key($orden, $visibles), $visibles);
    }

    public function getOcultos($zona)
    {
        $orden = $this->user->getBloques();
        $ocultos = array_filter($orden, function ($e) {
            return !$e;
        });

        return array_intersect_key($this->getBloques($zona), $ocultos);
    }

    public function get($zona, $bloqueId)
    {
        return $this->bloques[$zona][$bloqueId];
    }
}
