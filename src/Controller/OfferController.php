<?php

namespace App\Controller;

use App\Entity\Offer;
use App\Entity\User;
use App\Repository\OfferRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CategoryRepository;
use App\Repository\DepartmentRepository;
use Symfony\Component\HttpFoundation\Request;

class OfferController extends AbstractController
{
    #[Route('/offres', name: 'app_offer_index')]
    #[Route('/offres', name: 'app_offer_index')]
    public function index(
        Request $request,
        OfferRepository $offerRepository,
        CategoryRepository $categoryRepository,
        DepartmentRepository $departmentRepository
    ): Response
    {
        $keyword = $request->query->get('keyword', '');
        $category = $request->query->getInt('category', 0);
        $department = $request->query->getInt('department', 0);

        $offers = $offerRepository->findOnlineOffers(
            $keyword,
            $category,
            $department
        );

        $total = count($offers);

        $page = max(1, $request->query->getInt('page', 1));
        $totalPages = max(1, (int) ceil($total / 9));

        $page = min($page, $totalPages);

        return $this->render('offer/index.html.twig', [
            'offers' => array_slice($offers, ($page - 1) * 9, 9),
            'categories' => $categoryRepository->findAll(),
            'departments' => $departmentRepository->findBy([], [
                'name' => 'ASC',
            ]),
            'keyword' => $keyword,
            'selectedCategory' => $category,
            'selectedDepartment' => $department,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/offres/{id}', name: 'app_offer_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Offer $offer): Response
    {
        $user = $this->getUser();
        $author = $offer->getAuthor()->getUser();

        $isAuthor = $user instanceof User
            && $author !== null
            && $user->getId() === $author->getId();

        if (!$offer->isOnline() && !$isAuthor && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException();
        }

        return $this->render('offer/show.html.twig', [
            'offer' => $offer,
            'domain' => parse_url($offer->getExternalUrl(), PHP_URL_HOST),
        ]);
    }
}