<?php

namespace App\DataFixtures;


use App\Entity\School;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SchoolFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $schools = [
            ['EPITA', 'Le Kremlin-Bicêtre'],
            ['Epitech', 'Paris'],
            ['ESGI', 'Paris'],
            ['École 42', 'Paris'],
            ['Université Paris-Saclay', 'Orsay'],
            ['Université Paris-Est Créteil', 'Créteil'],
            ['EFREI', 'Villejuif'],
        ];
        foreach ($schools as [$name, $location]) {
            $school = new School();
            $school->setName($name);
            $school->setCity($location);
            $school->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($school);
        }
        $manager->flush();
    }
}
