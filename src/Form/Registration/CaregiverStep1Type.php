<?php

namespace App\Form\Registration;

use App\Entity\Caregiver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class CaregiverStep1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => [
                    'placeholder' => 'tu.email@ejemplo.com',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'El email es obligatorio']),
                    new Assert\Email(['message' => 'Email inválido'])
                ]
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => [
                    'label' => 'Contraseña',
                    'attr' => [
                        'placeholder' => 'Mínimo 8 caracteres',
                        'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirma la contraseña',
                    'attr' => [
                        'placeholder' => 'Repite tu contraseña',
                        'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                    ]
                ],
                'invalid_message' => 'Las contraseñas no coinciden',
                'mapped' => false,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La contraseña es obligatoria']),
                    new Assert\Length([
                        'min' => 8,
                        'minMessage' => 'La contraseña debe contener al menos {{ limit }} caracteres'
                    ])
                ]
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Nombre',
                'attr' => [
                    'placeholder' => 'Tu nombre',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'El nombre es obligatorio'])
                ]
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Apellido',
                'attr' => [
                    'placeholder' => 'Tu apellido',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'El apellido es obligatorio'])
                ]
            ])
            ->add('phone', TextType::class, [
                'label' => 'Teléfono',
                'attr' => [
                    'placeholder' => '612 345 678',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Caregiver::class,
        ]);
    }
}
