<?php

namespace SIU\MapucheBundle\Service;

use GuzzleHttp\Client;
use Symfony\Component\Finder\Finder;

class MapucheService
{
    protected $api;

    protected $legajo;

    public function __construct(Client $api)
    {
        $this->api = $api;
    }

    protected function extraerJson(\GuzzleHttp\Psr7\Response $response)
    {
        $body = $response->getBody();

        return json_decode($body, true);
    }

    public function unsetLegajo()
    {
        unset($this->legajo);
    }

    public function setLegajo($legajo)
    {
        $this->legajo = $legajo;

        return $this;
    }

    public function getLegajo()
    {
        if (!isset($this->legajo)) {
            throw new \Exception('El legajo no esta definido');
        }

        return $this->legajo;
    }

    /**
     * Verifica que exista un recurso mediante método HEAD
     *
     * En general, la api REST implementada con Toba emite un error 500
     * cuando el recurso no existe o no está implementado. Con esto intentamos
     * de forma simple verificarlo.
     *
     * @param  string $recurso la uri relativa del recurso
     * @param  array  $parametros opcional, parametros a pasar a la petición
     * @return boolean true cuando el recurso existe
     */
    protected function existeRecurso($recurso, $parametros = null)
    {
        $existe = false;

        try{
            $datos = $this->api->head($recurso, $parametros);
            $existe = true;
        } catch (\Exception $ex) {

            if ($ex->getCode() != 500) {
                $existe = true;
            }
        }

        return $existe;
    }

    public function getAgente()
    {
        $datos = $this->api->get("agentes/{$this->getLegajo()}");

        return $this->extraerJson($datos);
    }

    public function getDomicilios()
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/domicilios");

        $datos = $this->extraerJson($response);

        foreach ($datos as $key => $dato) {
            if (is_array($dato['piso'])) {
                $datos[$key]['piso'] = '-';
            }

            if (is_array($dato['dpto_oficina'])) {
                $datos[$key]['dpto_oficina'] = '-';
            }
        }

        return $datos;
    }

    public function getFamiliares()
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/familiares");

        $datos = $this->extraerJson($response);

        foreach ($datos as $key => $dato) {
            if (count($dato) == 1) {
                unset($datos[$key]);
            }
        }

        return $datos;
    }

    public function getCargosActivos()
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/cargos");

        return $this->extraerJson($response);
    }

    public function getRecibos()
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/recibos");

        return $this->extraerJson($response);
    }

    public function getRecibo($recibo, $liquidacion, $archivo = false)
    {
        $datos = $this->api->get("agentes/{$this->getLegajo()}/recibos/{$recibo}/pdf");

        return $datos->getBody();
    }

    public function getEmpleador()
    {
        $response = $this->api->get('empleador');

        return $this->extraerJson($response);
    }

    public function getImagen()
    {
        $datos = $this->api->get("agentes/{$this->getLegajo()}/imagen");

        return base64_encode($datos->getBody()->getContents());
    }

    public function getLaoSaldo()
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/lao/saldo");

        return $this->extraerJson($response);
    }

    public function getVacaciones($desde, $hasta)
    {
        $condicion_desde = "es_mayor_igual_que;{$desde}";
        $condicion_hasta = "es_menor_igual_que;{$hasta}";

        $response = $this->api->get("agentes/{$this->getLegajo()}/lao?fecha_desde={$condicion_desde}&fecha_hasta={$condicion_hasta}");

        return $this->extraerJson($response);
    }

    public function getLicencias($desde, $hasta)
    {
        $condicion_desde = "es_mayor_igual_que;{$desde}";
        $condicion_hasta = "es_menor_igual_que;{$hasta}";

        $response = $this->api->get("agentes/{$this->getLegajo()}/licencias?fecha_desde={$condicion_desde}&fecha_hasta={$condicion_hasta}");

        return $this->extraerJson($response);
    }

    public function getSaldoLAO($anio) {
        $condicion_desde = "es_igual_a;{$anio}";
        $response = $this->api->get("agentes/{$this->getLegajo()}/lao/credito_saldo_por_periodo?periodo={$condicion_desde}");

        return $this->extraerJson($response);
    }

    public function getRetencionesMensuales($anio)
    {
        $response = $this->api->get("agentes/{$this->getLegajo()}/retenciones/{$anio}/listado");

        $data = $this->extraerJson($response);

        $retenciones = [];
        foreach ($data[$anio] as $key => $value) {
            $retenciones[$key]['mes'] = $key;
            $retenciones[$key]['retencion'] = $value;
        }
        krsort($retenciones);

        return $retenciones;
    }

    public function getRetencionesAnuales()
    {
        $retenciones = [];

        $legajo = $this->getLegajo();

        $recurso = "agentes/$legajo/fanual";

        // mapuche >=3.5.0 implementa /agente/fanual
        /*
        if (!$this->existeRecurso($recurso)) {
            return $retenciones;
        }*/

        $response = $this->api->get($recurso);

        $data = $this->extraerJson($response);

        foreach ($data as $anio => $value) {
            $retenciones[$anio]['anio'] = $anio;
            $retenciones[$anio]['retencion'] = $value['monto'];
        }
        krsort($retenciones);

        return $retenciones;
    }

    public function getRetencionMensual($mes)
    {
        $datos = $this->api->get("agentes/{$this->getLegajo()}/retenciones/{$mes}");

        return $datos->getBody();
    }

    public function getRetencionAnual($anio)
    {
        $legajo = $this->getLegajo();
        // mapuche >=3.5.0 implementa /agente/fanual
        if (!$this->existeRecurso($recurso)) {
            return;
        }
        $response = $this->api->get("agentes/{$legajo}/fanual/{$anio}");
        return ($response->getStatusCode() === 200) ? $response->getBody(): '';
    }
}
