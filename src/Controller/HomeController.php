<?php

namespace App\Controller;

use App\Repository\OfferRepository;
use App\Repository\PersonRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        PersonRepository $personRepository,
        OfferRepository $offerRepository
    ): Response
    {
        return $this->render('home/index.html.twig', [
            'nombreAnciens' => $personRepository->countVisibleAlumni(),
            'offers' => $offerRepository->findLatestOffers(),
        ]);
    }
}
