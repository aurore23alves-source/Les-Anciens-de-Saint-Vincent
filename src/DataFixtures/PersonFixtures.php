<?php

namespace App\DataFixtures;

use App\Entity\Person;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PersonFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $personnes = [
            'person-0' => ['Sophie', 'Martin', 'user-0'],
            'person-1' => ['Nicolas', 'Moreau', 'user-1'],
            'person-2' => ['Léa', 'Dubois', 'user-2'],
            'person-3' => ['Karim', 'Haddad', 'user-3'],
            'person-4' => ['Emma', 'Roux', 'user-4'],
            'person-5' => ['Hugo', 'Laurent', 'user-5'],
            'person-6' => ['Julie', 'Robert', 'user-6'],
        ];

        $prenoms = [
            'Lucas', 'Camille', 'Thomas', 'Sarah', 'Adam',
            'Chloé', 'Yanis', 'Manon', 'Nathan', 'Inès'
        ];

        $noms = [
            'Dupont', 'Lefèvre', 'Bernard', 'Petit', 'Durand'
        ];

        // Les 50 anciens élèves
        $i = 1;

        foreach ($noms as $nom) {
            foreach ($prenoms as $prenom) {
                $personnes['person-alumni-' . $i] = [
                    $prenom,
                    $nom,
                    'alumni-' . $i
                ];

                $i++;
            }
        }

        // Les 5 élèves supplémentaires
        $eleves = [
            ['Jade', 'Simon'],
            ['Mehdi', 'Amar'],
            ['Louis', 'Richard'],
            ['Nora', 'Benali'],
            ['Arthur', 'Garnier'],
        ];

        foreach ($eleves as $index => [$prenom, $nom]) {
            $i = $index + 1;

            $personnes['person-student-' . $i] = [
                $prenom,
                $nom,
                'student-' . $i
            ];
        }

        // Les anciens élèves sans compte
        $anciens = [
            ['Antoine', 'Blanc'],
            ['Marie', 'Fontaine'],
            ['Julien', 'Mercier'],
            ['Laura', 'David'],
            ['Paul', 'Michel'],
            ['Alice', 'Muller'],
        ];

        foreach ($anciens as $index => [$prenom, $nom]) {
            $personnes['person-recensed-' . $index] = [
                $prenom,
                $nom,
                null
            ];
        }

        // Création de toutes les fiches
        foreach ($personnes as $reference => [$prenom, $nom, $compte]) {
            $person = new Person();

            $person->setFirstName($prenom);
            $person->setLastName($nom);
            $person->setCreatedAt(new \DateTimeImmutable());
            $person->setUpdatedAt(new \DateTimeImmutable());

            $person->setDirectoryVisible(true);
            $person->setAcceptsContact(true);
            $person->setManagedBy('owner');
            $person->setPromptUpdate(false);

            $person->setHelpOrientation(false);
            $person->setHelpJobDiscovery(false);
            $person->setHelpCvReview(false);
            $person->setHelpInternship(false);
            $person->setHelpSchoolTalk(false);

            if ($compte !== null) {
                $user = $this->getReference($compte, User::class);
                $person->setUser($user);

                if ($user->getRole() === 'staff') {
                    $person->setManagedBy('admin');
                    $person->setDirectoryVisible(false);
                    $person->setAcceptsContact(false);
                } else {
                    $person->setContactEmail(
                        $reference . '@example.test'
                    );
                }

                if ($user->getRole() === 'alumni') {
                    $person->setHelpOrientation(true);
                    $person->setHelpInternship(true);
                }
            } else {
                $person->setUser(null);
                $person->setManagedBy('admin');

                if ($reference !== 'person-recensed-5') {
                    $person->setInformedAt(new \DateTimeImmutable());
                }
            }

            // Les fiches qui ne doivent pas apparaître
            if ($reference === 'person-6' || $reference === 'person-recensed-5') {
                $person->setDirectoryVisible(false);
            }

            $manager->persist($person);
            $this->addReference($reference, $person);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}