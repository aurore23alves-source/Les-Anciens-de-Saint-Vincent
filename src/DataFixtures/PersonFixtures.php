<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PersonFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $persons = [
            ['Aurore', 'Alves', 'owner', 'aurore@example.com', true],
            ['Sarah', 'Kande', 'owner', 'sarah@example.com', false],
            ['Emma', 'Bernard', 'owner', 'emma@example.com', true],
        ];

        foreach ($persons as [$firstName, $lastName, $role, $email, $isActive]) {
            $person = new Person();
            $person->setFirstName($firstName);
            $person->setLastName($lastName);
            $person->setRole($role);
            $person->setEmail($email);
            $person->setIsActive($isActive);

            $manager->persist($person);
        }

        $manager->flush();
    }
}
