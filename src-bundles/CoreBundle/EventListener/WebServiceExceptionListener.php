<?php

namespace CoreBundle\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerAwareInterface;
use Symfony\Component\DependencyInjection\ContainerAwareTrait;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use GuzzleHttp\Exception\RuntimeException;
use Twig\Environment;

class WebServiceExceptionListener implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    protected $twig;
    protected $logger;
    protected $debug;

    public function __construct(Environment $twig, LoggerInterface $logger, $debug)
    {
        $this->twig = $twig;
        $this->logger = $logger;
        $this->debug = $debug;
    }

    public function onKernelException(ExceptionEvent $event)
    {
        $exception = $event->getThrowable();
        if (!is_a($exception, 'RuntimeException', true) || !$event->isMasterRequest() || $this->debug) {
            return;
        }
        $this->logger->error($exception->getMessage());

        $response = $this->renderResponse('@Core/Exception/webservice.html.twig',[]);
        $event->setResponse($response);
    }

    protected function renderResponse($template, $parameters)
    {
        $response = new Response();

        $response->setContent($this->twig->render($template, $parameters));

        return $response;
    }
}
