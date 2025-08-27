<?php

namespace CoreBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class TourController extends AbstractController
{
    public function vistoAction($visto)
    {
        $user = $this->getUser();

        $user->setTourVisto($visto);

        //TODO: dejamos esto, quizá algun dia tengamos tour de nuevo ...
//        $em = $this->getDoctrine()->getManager();
//        $em->persist($user);
//        $em->flush();

        return new JsonResponse($user);
    }
}
