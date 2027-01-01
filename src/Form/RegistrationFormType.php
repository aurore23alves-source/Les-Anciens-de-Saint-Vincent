<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $annees = [];

        for ($i = (int) date('Y') + 2; $i >= 2000; $i--) {
            $annees[$i] = $i;
        }

        $builder
            ->add('role', ChoiceType::class, [
                'label' => 'Profil',
                'choices' => [
                    'Je suis en BTS ou en Bachelor à Saint-Vincent' => 'student',
                    'J’ai fait mon BTS ou mon Bachelor à Saint-Vincent' => 'alumni',
                ],
                'expanded' => true,
                'constraints' => [
                    new Assert\NotBlank(),
                ],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'mapped' => false,
                'constraints' => [
                    new Assert\NotBlank(message: 'Saisissez votre prénom.'),
                    new Assert\Length(max: 100),
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'mapped' => false,
                'constraints' => [
                    new Assert\NotBlank(message: 'Saisissez votre nom.'),
                    new Assert\Length(max: 100),
                ],
            ])
            ->add('btsYear', ChoiceType::class, [
                'label' => 'BTS SIO - Année de sortie',
                'choices' => $annees,
                'mapped' => false,
                'required' => false,
                'placeholder' => 'Choisir une année',
            ])
            ->add('bachelorYear', ChoiceType::class, [
                'label' => 'Bachelor - Année de sortie',
                'choices' => $annees,
                'mapped' => false,
                'required' => false,
                'placeholder' => 'Choisir une année',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'first_options' => ['label' => 'Mot de passe'],
                'second_options' => ['label' => 'Confirmation du mot de passe'],
                'invalid_message' => 'Les deux mots de passe ne correspondent pas.',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Length(min: 10, max: 4096),
                    new Assert\Regex(
                        pattern: '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9\s]).*$/',
                        message: 'Le mot de passe doit contenir une majuscule, une minuscule, un chiffre et un caractère spécial.'
                    ),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'J’ai lu et j’accepte les conditions d’utilisation et la politique de confidentialité.',
                'mapped' => false,
                'constraints' => [
                    new Assert\IsTrue(
                        message: 'Acceptez les conditions pour vous inscrire.'
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}