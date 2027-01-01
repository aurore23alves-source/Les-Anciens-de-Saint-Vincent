<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $comptes = [
            'user-0' => ['admin@example.test', 'staff', 'active', true],
            'user-1' => ['personnel@example.test', 'staff', 'active', false],
            'user-2' => ['eleve@example.test', 'student', 'active', false],
            'user-3' => ['attente@example.test', 'student', 'pending', false],
            'user-4' => ['refuse@example.test', 'alumni', 'refused', false],
            'user-5' => ['desactive@example.test', 'alumni', 'disabled', false],
            'user-6' => ['masque@example.test', 'alumni', 'active', false],
        ];

        // Ajouter 50 anciens élèves au tableau
        for ($i = 1; $i <= 50; $i++) {
            $comptes['alumni-' . $i] = [
                'ancien' . $i . '@example.test',
                'alumni',
                'active',
                false
            ];
        }

        // Ajouter 5 élèves supplémentaires
        for ($i = 1; $i <= 5; $i++) {
            $comptes['student-' . $i] = [
                'eleve' . $i . '@example.test',
                'student',
                'active',
                false
            ];
        }

        foreach ($comptes as $reference => [$email, $role, $status, $isAdmin]) {
            $user = new User();

            $user->setEmail($email);
            $user->setRole($role);
            $user->setStatus($status);
            $user->setIsAdmin($isAdmin);
            $user->setCreatedAt(new \DateTimeImmutable());

            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'SaintVincent2027!')
            );

            $manager->persist($user);
            $this->addReference($reference, $user);
        }

        $manager->flush();
    }
}