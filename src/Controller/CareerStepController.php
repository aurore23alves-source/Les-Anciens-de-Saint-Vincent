<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CareerStepController extends AbstractController
{
    #[Route('/parcours', name: 'app_career_step')]
    public function index(): Response
    {
        return $this->render('career_step/index.html.twig');
    }
}