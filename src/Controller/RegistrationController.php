<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Person;
use App\Entity\PersonFormation;
use App\Form\RegistrationFormType;
use App\Repository\FormationRepository;
use App\Repository\PersonFormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_registration', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        FormationRepository $formationRepository,
        PersonFormationRepository $personFormationRepository
    ): Response
    {
        $user = new User();

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $btsYear = $form->get('btsYear')->getData();
            $bachelorYear = $form->get('bachelorYear')->getData();

            // Au moins une formation est obligatoire
            if ($btsYear === null && $bachelorYear === null) {
                $this->addFlash(
                    'danger',
                    'Indiquez l’année de sortie d’au moins une formation.'
                );

                return $this->render('registration/index.html.twig', [
                    'form' => $form,
                ], new Response('', 422));
            }

            // Création de la fiche Person
            $person = new Person();

            $person->setFirstName($form->get('firstName')->getData());
            $person->setLastName($form->get('lastName')->getData());
            $person->setManagedBy('owner');
            $person->setCreatedAt(new \DateTimeImmutable());

            $person->setUser($user);

            // Préparation des formations
            $annees = [
                'bts-sio' => $btsYear,
                'bachelor' => $bachelorYear,
            ];

            $personFormations = [];

            foreach ($annees as $slug => $annee) {

                if ($annee !== null) {

                    $formation = $formationRepository->findOneBy([
                        'slug' => $slug,
                    ]);

                    if ($formation === null) {
                        throw $this->createNotFoundException(
                            'Formation introuvable.'
                        );
                    }

                    // Vérification des doublons
                    if ($personFormationRepository->hasDuplicate(
                        $person->getFirstName(),
                        $person->getLastName(),
                        $formation,
                        $annee
                    )) {
                        $this->addFlash(
                            'danger',
                            'Une fiche existe déjà à votre nom dans la promotion '
                            . $formation->getName() . ' ' . $annee
                            . '. Contactez le lycée.'
                        );

                        return $this->render('registration/index.html.twig', [
                            'form' => $form,
                        ], new Response('', 422));
                    }

                    $personFormation = new PersonFormation();

                    $personFormation->setPerson($person);
                    $personFormation->setFormation($formation);
                    $personFormation->setGraduationYear($annee);

                    $personFormations[] = $personFormation;
                }
            }

            // Création du compte
            $user->setStatus('pending');
            $user->setIsAdmin(false);
            $user->setCreatedAt(new \DateTimeImmutable());

            // Hachage du mot de passe
            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            // Enregistrement
            $entityManager->persist($user);
            $entityManager->persist($person);

            foreach ($personFormations as $personFormation) {
                $entityManager->persist($personFormation);
            }

            $entityManager->flush();

            $this->addFlash(
                'success',
                'Votre inscription est envoyée, '
                . $person->getFirstName()
                . '. Vous pourrez vous connecter dès que votre compte sera validé.'
            );

            return $this->redirectToRoute('app_registration');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash(
                'danger',
                'Le formulaire comporte des erreurs. Corrigez les champs signalés.'
            );
        }

        return $this->render('registration/index.html.twig', [
            'form' => $form,
        ]);
    }
}