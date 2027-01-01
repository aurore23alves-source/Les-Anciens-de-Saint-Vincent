<?php

namespace App\DataFixtures;

use App\Entity\Offer;
use App\Entity\Person;
use App\Entity\Company;
use App\Entity\Category;
use App\Entity\Department;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class OfferFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $offers = [
            ['Stage développeur web', 0, 0, '75', 'published', '-1 day', '+20 days'],
            ['Alternance développeur PHP', 1, 1, '60', 'published', '-2 days', '+25 days'],
            ['Stage web design', 2, 0, '94', 'published', '-3 days', '+15 days'],
            ['CDI développeur informatique', 3, 4, '69', 'published', '-4 days', '+30 days'],
            ['Alternance technicien réseau', 4, 1, '91', 'published', '-5 days', '+20 days'],
            ['Job étudiant informatique', 5, 2, '93', 'published', '-6 days', '+10 days'],
            ['CDD technicien informatique', 6, 3, '92', 'published', '-40 days', '+5 days'],
            ['Stage développeur Symfony', 7, 0, '78', 'published', '-7 days', '-1 day'],
            ['CDI administrateur systèmes', 3, 4, '69', 'withdrawn', '-8 days', '+15 days'],
        ];

        foreach ($offers as $index => [$title, $company, $category, $department, $status, $publication, $deadline]) {
            $offer = new Offer();

            $offer->setTitle($title);

            $offer->setAuthor(
                $this->getReference('person-alumni-' . ($index + 1), Person::class)
            );

            $offer->setCompany(
                $this->getReference('company-' . $company, Company::class)
            );

            $offer->setCategory(
                $this->getReference('category-' . $category, Category::class)
            );

            $offer->setDepartment(
                $this->getReference('department-' . $department, Department::class)
            );

            $offer->setSummary('Nous recherchons une personne motivée dans le domaine informatique.');
            $offer->setAlumniNote('Une opportunité intéressante pour les élèves et anciens élèves de Saint-Vincent.');
            $offer->setExternalUrl('https://example.test/offres/' . $index);

            $offer->setStatus($status);
            $offer->setContactAllowed(true);
            $offer->setPublishedAt(new \DateTimeImmutable($publication));
            $offer->setApplicationDeadline(new \DateTime($deadline));
            $offer->setCreatedAt(new \DateTimeImmutable($publication));
            $offer->setUpdatedAt(new \DateTimeImmutable());

            $manager->persist($offer);
            $this->addReference('offer-' . $index, $offer);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PersonFixtures::class,
            CompanyFixtures::class,
            CategoryFixtures::class,
            DepartmentFixtures::class,
        ];
    }
}