<?php

namespace Unq\KilmeBundle\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;

class MapucheServiceTest extends WebTestCase
{
    private static $service;

    public function setUp()
    {
        try {
            static::$service->setLegajo(10045);
            $datos = static::$service->getAgente();
        } catch (ServerException $e) {
            $this->markTestSkipped(
                'No hay conexión con el servidor'
            );
        } catch (RequestException $e) {
            $this->markTestSkipped(
                'No hay conexión con el servidor'
            );
        }
        static::$service->unsetLegajo(10045);
    }

    public static function setUpBeforeClass()
    {
        //start the symfony kernel
         $kernel = static::createKernel();
        $kernel->boot();

         //get the DI container
         $container = $kernel->getContainer();

         //now we can instantiate our service (if you want a fresh one for
         //each test method, do this in setUp() instead
         static::$service = $container->get('mapuche');
    }

    public function testGetRecibosShouldFail()
    {
        $this->setExpectedException('\Exception', 'El legajo no esta definido');
        static::$service->getRecibos();
    }

    public function testGetAgente()
    {
        static::$service->setLegajo(10045);
        $datos = static::$service->getAgente();
    }

    public function testGetFamiliares()
    {
        static::$service->setLegajo(10045);
        $datos = static::$service->getFamiliares();
    }

    public function testGetDomicilios()
    {
        static::$service->setLegajo(10045);
        $recibos = static::$service->getDomicilios();
    }

    public function testGetCargosActivos()
    {
        static::$service->setLegajo(10045);
        $recibos = static::$service->getCargosActivos();
    }

    public function testGetRecibos()
    {
        static::$service->setLegajo(10045);
        $recibos = static::$service->getRecibos();
        //var_dump($recibos);
    }

    public function testGetRecibo()
    {
        static::$service->setLegajo(10045);
        static::$service->getRecibo(136474, 1868);
    }

    public function testGetReciboAsFile()
    {
        static::$service->setLegajo(10045);
        $archivo = static::$service->getRecibo(136474, 1868, true);
    }
}
