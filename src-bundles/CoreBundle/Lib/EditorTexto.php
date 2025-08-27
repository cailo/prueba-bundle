<?php

namespace CoreBundle\Lib;

/**
 * Permite hacer reemplazos masivos en una cadena de texto.
 */
class EditorTexto
{
    protected $sustituciones;
    protected $id_sustitucion;

    /**
     * Ingresa criterios de reemplazo.
     *
     * @param string $texto_buscado   Exp. regular
     * @param string $texto_reemplazo
     */
    public function agregarSustitucion($texto_buscado, $texto_reemplazo)
    {
        $this->sustituciones[ $this->id_sustitucion ]['buscado'] = $texto_buscado;
        $this->sustituciones[ $this->id_sustitucion ]['reemplazo'] = $texto_reemplazo;
        ++$this->id_sustitucion;
    }

    /**
     * Procesa todos las sustituciones ingresadas.
     *
     * @param string $texto
     *
     * @return string texto resultante
     */
    public function procesar($texto)
    {
        foreach ($this->sustituciones as $sustitucion) {
            $texto = preg_replace($sustitucion['buscado'], $sustitucion['reemplazo'], $texto);
        }

        return $texto;
    }
}
