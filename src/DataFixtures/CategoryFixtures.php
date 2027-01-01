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
        ['Stage', 'discovery'],
        ['Alternance', 'work_study'],
        ['Job étudiant', 'job'],
        ['CDD', 'job'],
        ['CDI', 'job'],
    ];

        foreach ($categories as $index => [$name, $family]) {
            $category = new Category();

            $category->setName($name);
            $category->setFamily($family);

            $manager->persist($category);
            $manager->persist($category);
            $this->addReference('category-' . $index, $category);
        }

        $manager->flush();
    }
}