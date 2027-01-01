<?php

namespace App\DataFixtures;

use App\Entity\Company;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CompanyFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $companies = [
            ['NovaTech', 'Paris'],
            ['Nodevo', 'Chantilly'],
            ['Pixel Studio', 'Vincennes'],
            ['Dev Solutions', 'Lyon'],
            ['Cloud Factory', 'Massy'],
            ['NextCode', 'Montreuil'],
            ['DataVision', 'Nanterre'],
            ['WebConnect', 'Versailles'],
        ];

        foreach ($companies as $index => [$name, $location]) {
            $company = new Company();

            $company->setName($name);
            $company->setCity($location);
            $company->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($company);
            $this->addReference('company-' . $index, $company);
        }

        $manager->flush();
    }
}