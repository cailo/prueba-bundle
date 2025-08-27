<?php

namespace SIU\MapucheBundle\Controller;

use CoreBundle\Controller\CoreController;
use Knp\Component\Pager\PaginatorInterface;
use Psr\Log\LoggerInterface;
use SIU\MapucheBundle\Service\MapucheService;
use Symfony\Component\HttpFoundation\Response;

class MapucheController extends CoreController
{
    private $view_path = '@SIUMapuche/Mapuche/';
    /**
     * @var MapucheService
     */
    private $mapuche;
    /**
     * @var PaginatorInterface
     */
    private $paginator;

    /**
     * @var LoggerInterfaceo
     */
    protected $logger;

    public function __construct(PaginatorInterface $paginator, LoggerInterface $logger)
    {
        $this->paginator = $paginator;
        $this->logger = $logger;
    }

    //*******************************************************************//
    //*						Información General del Agente								 *//
    //*******************************************************************//

    public function datosAgenteAction()
    {
        $modelo = $this->buscarModelo();
        $agente = $modelo->getAgente();
        $perfil = $modelo->getImagen();

        $parametros = [
            'agente' => $agente,
            'perfil' => $perfil
        ];
        return $this->render($this->view_path.'datos_agentes/_datos_agente.html.twig', $parametros);
    }

    public function agenteImagenAction()
    {
        $modelo = $this->buscarModelo();
        $imagen = $modelo->getImagen();
        $response = new BinarResponse($imagen); //WTF is this?
        $disposition = $response->headers->makeDisposition('attachment', 'imagen.png');
        $response->headers->set('Content-Disposition', $disposition);
        $response->headers->set('Content-Type', 'image/png');

        return $response;
    }

    public function agenteDomiciliosAction()
    {
        $modelo = $this->buscarModelo();
        $domicilios = $modelo->getDomicilios();

        $parametros = [
            'domicilios' => $domicilios,
        ];
        return $this->render($this->view_path.'datos_agentes/domicilios.html.twig', $parametros);
    }

    public function agenteFamiliaresAction()
    {
        $familiares = $this->buscarModelo()->getFamiliares();

        $parametros = [
            'familiares' => $familiares,
        ];
        return $this->render($this->view_path.'datos_agentes/familiares.html.twig', $parametros);
    }

    //*******************************************************************//
    //*						Información Laboral del Agente								 *//
    //*******************************************************************//

    public function datosAgenteEmpleadorAction()
    {
        $modelo = $this->buscarModelo();
        $empleador = $modelo->getEmpleador();
        $agente = $modelo->getAgente();

        $parametros = [
            'empleador' => $empleador,
            'agente' => $agente,
        ];
        return $this->render($this->view_path.'relacion_laboral/empleador.html.twig', $parametros);
    }

    public function agenteRelacionLaboralAction()
    {
        $cargos = $this->buscarModelo()->getCargosActivos();

        $parametros = [
            'cargos' => $cargos,
        ];
        return $this->render($this->view_path.'relacion_laboral/cargos.html.twig', $parametros);
    }

    public function agenteCargosAction()
    {
        $modelo = $this->buscarModelo();
        $cargos = $modelo->getCargosActivos();

        $parametros = [
            'cargos' => $cargos,
        ];
        return $this->render($this->view_path.'relacion_laboral/cargos.html.twig', $parametros);
    }

    public function recibosAction($pagina)
    {
        $modelo = $this->buscarModelo();
        $recibos = $modelo->getRecibos();

        $recibos = array_filter($recibos, function ($r) {
            return $r['recibo'] && $r['liquidacion'];
        });
        $pagination = $this->paginator->paginate(array_reverse($recibos), $pagina, 14);

        $parametros = [
            'pagination' => $pagination,
        ];
        return $this->render($this->view_path.'relacion_laboral/recibos.html.twig', $parametros);
    }

    public function reciboDescargaAction($recibo, $liquidacion)
    {
        $filename = "recibo$recibo-$liquidacion.pdf";

        $modelo = $this->buscarModelo();
        $reciboData = $modelo->getRecibo($recibo, $liquidacion, true);

        $response = new Response($reciboData);
        $disposition = $response->headers->makeDisposition('attachment', $filename);
        $response->headers->set('Content-Disposition', $disposition);
        $response->headers->set('Content-Type', 'application/pdf');

        return $response;
    }

    public function agenteRetencionesAction()
    {
        $modelo = $this->buscarModelo();
        $mes = date('m');
        $anio = ($mes === '01') ? date('Y') -1 : date('Y');
        $mensuales = $modelo->getRetencionesMensuales($anio);
        $anuales = $modelo->getRetencionesAnuales();

        $parametros = [
            'retenciones_mensuales' => $mensuales,
            'retenciones_anuales' => $anuales,
            'anio' => $anio
        ];
        return $this->render($this->view_path.'relacion_laboral/retenciones.html.twig', $parametros);
    }

    public function retencionMensualDescargaAction($mes)
    {
        $filename = "retencion-mensual-$mes.pdf";

        $modelo = $this->buscarModelo();
        $data = $modelo->getRetencionMensual($mes);

        $response = new Response($data);
        $disposition = $response->headers->makeDisposition('attachment', $filename);
        $response->headers->set('Content-Disposition', $disposition);
        $response->headers->set('Content-Type', 'application/pdf');

        return $response;
    }

    public function retencionAnualDescargaAction($anio)
    {

        $filename = "retencion-anual-$anio.pdf";

        $modelo = $this->buscarModelo();
        $data = $modelo->getRetencionAnual($anio);

        $response = new Response($data);
        $disposition = $response->headers->makeDisposition('attachment', $filename);
        $response->headers->set('Content-Disposition', $disposition);
        $response->headers->set('Content-Type', 'application/pdf');

        return $response;
    }

    //*******************************************************************//
    //*				Información Vacaciones y Licencias del Agente				 *//
    //*******************************************************************//

    public static function agenteSaldosVacaciones($modelo)
    {
        $saldo_dias = $modelo->getLaoSaldo();
        $anio = date('Y');
        $saldo_anio_actual = $modelo->getSaldoLao($anio);
        $saldo_anio_anterior = $modelo->getSaldoLao($anio-1);
        $saldo_anio_prox = $modelo->getSaldoLao($anio+1);

        $parametros = [
            'anio' => $anio,
            'saldo_anio_actual' => $saldo_anio_actual,
            'saldo_anio_anterior' => $saldo_anio_anterior,
            'saldo_anio_prox' => $saldo_anio_prox,
        ];

        return $parametros;
    }

    public function agenteVacacionesAction()
    {
        $modelo = $this->buscarModelo();

        $saldo_dias = $modelo->getLaoSaldo();

        $hasta = date('Y-m-d', strtotime("+1 year"));
        $desde = date('Y-m-d', strtotime("-3 year"));

        $vacaciones = $modelo->getVacaciones($desde, $hasta);

        usort($vacaciones, function ($a, $b) {
            return ($a['fecha_desde'] > $b['fecha_desde']) ? -1 : 1;
        });

        $data = [
            ['title' => 'Vacaciones del año', 'detalle' => $vacaciones],
        ];

        $parametros_saldo = self::agenteSaldosVacaciones($modelo);

        $parametros_vacaciones = [
            'saldo_dias' => $saldo_dias,
            'data' => $data
        ];

        $parametros = array_merge($parametros_saldo, $parametros_vacaciones);

        return $this->render($this->view_path.'vacaciones_licencias/vacaciones.html.twig', $parametros);
    }

    public function agenteLicenciasAction()
    {
        $modelo = $this->buscarModelo();

        $saldo_dias = $modelo->getLaoSaldo();

        $hasta = date('Y-m-d', strtotime("+1 year"));
        $desde = date('Y-m-d', strtotime("-3 year"));

        $licencias = $modelo->getLicencias($desde, $hasta);

        usort($licencias, function ($a, $b) {
            return ($a['fecha_desde'] > $b['fecha_desde']) ? -1 : 1;
        });


        $data = [
            ['title' => 'Licencias', 'detalle' => $licencias],
        ];

        $parametros_saldo = self::agenteSaldosVacaciones($modelo);

        $parametros_licencias = [
            'saldo_dias' => $saldo_dias,
            'data' => $data
        ];

        $parametros = array_merge($parametros_saldo, $parametros_licencias);

        return $this->render($this->view_path.'vacaciones_licencias/licencias.html.twig', $parametros);
    }

    //*******************************************************************//
    //*										Utilidades												 *//
    //*******************************************************************//

    protected function buscarModelo()
    {
        $campoLegajo = $this->getParameter('idp.atributo_legajo');
        $samlA = $this->getToken()->getAttributes();

        //Busca por campo alternativo, si no existe defaultea
        $legajo = (isset($samlA[$campoLegajo])) ? $samlA[$campoLegajo][0] : $this->getUser()->getLegajo();
        return $this->mapuche->setLegajo($legajo);
    }

    /**
     * @required
     */
    public function setMapucheService(MapucheService $mapuche)
    {
        $this->mapuche = $mapuche;
    }
}
