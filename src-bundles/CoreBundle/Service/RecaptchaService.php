<?php

namespace CoreBundle\Service;

use Exception;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;
use GuzzleHttp\Exception\ClientException;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Clase que permite la definición de un servicio, para el caso, se utiliza como la clase que realiza
 * las peticións hacia algun SP.  Para la configuración del servicio o del cliente Guzzle que utiliza puede ver
 * el archivo en resources/config/service.yml
 *
 * @author Diego Zanardi ( dzanardi@siu.edu.ar )
 * @see http://symfony.com/doc/current/book/service_container.html
 */
class RecaptchaService
{
    /**
    * Se instancia como cliente HTTP para luego realizar las peticiones como cliente
    * a la url definido en su configuración
    *
    * @var GuzzleHttp\Client
    */
    protected $api;

   /**
    * @var LoggerInterface
    */
    private $logger;
    
    private $recaptchaSecret;

   public function __construct(Client $api, LoggerInterface $logger,string $seguridad_recaptcha_clave)
   {
       $this->api = $api;
       $this->logger = $logger;
       $this->recaptchaSecret = $seguridad_recaptcha_clave;
   }


   function verificarReCaptcha($recaptchaResponse)
   {
        $recurso = "recaptcha/api/siteverify";
        $contexto = [
            'recurso' => $recurso,
            'response_recapcha' => $recaptchaResponse,
        ];
        $this->logger->debug("Envio de datos para verificación de recaptcha de google.", $contexto);
                    
        $data = [
            'secret' => $this->recaptchaSecret,
            'response'=> $recaptchaResponse
        ];
        try {
            $response = $this->api->post($recurso, ['query' =>  $data]);            
            return json_decode($response->getBody(), true);
        } catch (ClientException $e) {
            $this->logger->error('Error verificando Captcha' , [$e->getCode(), $e->getMessage()]);
            return json_decode($e->getResponse()->getBody(), true);
        }
   }
    
}