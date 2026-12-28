<?php

namespace App\DataFixtures;


use App\Entity\Sector;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SectorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $sectors = [
            ['Développement web'],
            ['Développement logiciel'],
            ['Systèmes et réseaux'],
            ['Cybersécurité'],
            ['Intelligence artificielle'],
            ['Jeu vidéo'],
            ['Data science'],
            ['Informatique mobile'],
        ];

        foreach ($sectors as [$name]) {
            $sector = new Sector();
            $sector->setName($name);
            $manager->persist($sector);
        }
        $manager->flush();
    }
}
