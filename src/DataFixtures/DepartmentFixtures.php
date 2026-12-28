<?php

namespace App\DataFixtures;

use App\Entity\Department;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DepartmentFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $departments = [
            ['75', 'Paris'],
            ['77', 'Seine-et-Marne'],
            ['78', 'Yvelines'],
            ['91', 'Essonne'],
            ['92', 'Hauts-de-Seine'],
            ['93', 'Seine-Saint-Denis'],
            ['94', 'Val-de-Marne'],
            ['60', 'Oise'],
        ];

        foreach ($departments as [$code, $name]) {
            $department = new Department();

            $department->setCode($code);
            $department->setName($name);

            $manager->persist($department);
        }

        $manager->flush();
    }
}
