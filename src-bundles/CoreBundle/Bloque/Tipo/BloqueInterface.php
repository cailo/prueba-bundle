<?php

namespace CoreBundle\Bloque\Tipo;

interface BloqueInterface
{
    public function getResponse();

    public function isVisibleForUser($user, array $samlAtributos);
}
