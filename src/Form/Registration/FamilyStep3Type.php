<?php

namespace App\Form\Registration;

use App\Entity\Family;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FamilyStep3Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('elderlySituation', ChoiceType::class, [
                'label' => 'Situación de la persona mayor',
                'choices' => [
                    'Autónoma' => 'autonome',
                    'Semi-dependiente' => 'semi_dependante',
                    'Dependiente' => 'dependante',
                    'Gran dependencia' => 'grande_dependance',
                ],
                'attr' => [
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false,
                'placeholder' => 'Selecciona una opción'
            ])
            ->add('needsDescription', TextareaType::class, [
                'label' => 'Descripción de las necesidades',
                'attr' => [
                    'placeholder' => 'Describe las necesidades específicas (ayuda a la movilidad, preparación de comidas, compañía, etc.)',
                    'rows' => 5,
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false,
                'help' => 'Esta información ayudará a los cuidadores a comprender mejor tus necesidades'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Family::class,
        ]);
    }
}
