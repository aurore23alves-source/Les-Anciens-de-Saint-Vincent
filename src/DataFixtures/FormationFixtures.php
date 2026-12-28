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
            ['BTS SIO SLAM', 'Solutions logicielles et applications métiers', 'bts-sio-slam'],
            ['BTS SIO SISR', 'Solutions d’infrastructure, systèmes et réseaux', 'bts-sio-sisr'],
            ['BTS CIEL', 'Cybersécurité, informatique et réseaux, électronique', 'bts-ciel'],
            ['BUT Informatique', 'Bachelor universitaire de technologie informatique', 'but-informatique'],
            ['Licence Informatique', 'Licence mention informatique', 'licence-informatique'],
            ['Master Informatique', 'Master mention informatique', 'master-informatique'],
            ['Bachelor Dev Web', 'Bachelor développement web', 'bachelor-dev-web'],
        ];

        foreach ($formations as [$name, $description, $slug]) {
            $formation = new Formation();
            $formation->setName($name);
            $formation->setDescription($description);
            $formation->setSlug($slug);
            $manager->persist($formation);
        }

        $manager->flush();
    }
}
