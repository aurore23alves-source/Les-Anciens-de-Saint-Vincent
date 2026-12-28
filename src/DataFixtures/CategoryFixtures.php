<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['Stage', 'stage'],
            ['Alternance', 'alternance'],
            ['CDI', 'emploi'],
            ['CDD', 'emploi'],
            ['Freelance', 'emploi'],
        ];

        foreach ($categories as [$name, $family]) {
            $category = new Category();

            $category->setName($name);
            $category->setFamily($family);

            $manager->persist($category);
        }

        $manager->flush();
    }
}