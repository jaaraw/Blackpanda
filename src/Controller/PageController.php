<?php

namespace Jaaraw\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class PageController extends AbstractController {

    #[Route("/", "home")]
    public function home() : Response {
        return $this->render("base.html.twig", []);

    }
    #[Route("/ahoj")]
    public function ahoj() : Response {
        return $this->render("ahoj.html.twig", ['nadpis' => 'ahoj', 'ahoj' => 'zabiju se']);

    }
}