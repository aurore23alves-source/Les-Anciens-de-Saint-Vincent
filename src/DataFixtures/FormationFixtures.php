<?php

namespace App\DataFixtures;


use App\Entity\Formation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FormationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $formations = [
            ['BTS SIO', 'BTS Services informatiques aux organisations, option SLAM', 'bts-sio'],
            ['Bachelor', 'Bachelor Développement Web & Management de projet', 'bachelor'],
        ];

        foreach ($formations as [$name, $fullName, $slug]) {
            $formation = new Formation();
            $formation->setName($name);
            $formation->setFullName($fullName);
            $formation->setSlug($slug);
            $manager->persist($formation);
        }

        $manager->flush();


    }
}
