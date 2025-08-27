<?php

namespace CoreBundle\Controller;

use CoreBundle\Bloque\BloqueManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class BloqueController extends AbstractController
{
    protected $manager;

    /**
     * @required
     */
    public function setCoreBloqueManager(BloqueManager $manager)
    {
        $this->manager = $manager;
    }

    public function bloquesAction($zona)
    {
        $visibles = $this->manager->getVisibles($zona);
        $ocultos = $this->manager->getOcultos($zona);

        $template = "@Core/Bloque/Zona/$zona.html.twig";

        return $this->render($template, array(
            'visibles' => $visibles,
            'ocultos' => $ocultos,
            'zona' => $zona,
        ));
    }

    public function renderBloqueAction($zona, $bloqueId)
    {
        $bloque = $this->manager->get($zona, $bloqueId);
        $this->denyAccessUnlessGranted('view', $bloque);

        return $bloque->getResponse();
    }

    public function persistOrdenAction(Request $request)
    {
        if (!$request->isXmlHttpRequest()) {
            throw $this->createNotFoundException();
        }

        $orden = $request->get('bloques');
        $this->manager->setOrden($orden);

        return new Response();
    }

    public function ocultarAction(Request $request)
    {
        if (!$request->isXmlHttpRequest()) {
            throw $this->createNotFoundException();
        }

        return new Response();
    }
}
