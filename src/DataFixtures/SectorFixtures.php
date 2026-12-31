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
            'Numérique et ESN',
            'Édition de logiciels',
            'Télécommunications et hébergement',
            'Agence web et communication',
            'Banque et assurance',
            'Commerce et distribution',
            'Industrie',
            'Transport et logistique',
            'Santé et action sociale',
            'Administration publique',
            'Enseignement et formation',
            'Énergie et environnement',
            'Bâtiment et immobilier',
            'Conseil et services aux entreprises',
            'Autre secteur',
        ];

        foreach ($sectors as [$name]) {
            $sector = new Sector();
            $sector->setName($name);
            $manager->persist($sector);
        }
        $manager->flush();
    }
}
