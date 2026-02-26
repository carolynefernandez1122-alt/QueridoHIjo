<?php

namespace App\Form\Registration;

use App\Entity\Caregiver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CaregiverStep3Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('address', TextType::class, [
                'label' => 'Dirección',
                'attr' => [
                    'placeholder' => 'Calle, número, piso...',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false
            ])
            ->add('postalCode', TextType::class, [
                'label' => 'Código postal',
                'attr' => [
                    'placeholder' => '28001',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false
            ])
            ->add('city', TextType::class, [
                'label' => 'Ciudad',
                'attr' => [
                    'placeholder' => 'Madrid',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false
            ])
            ->add('interventionZone', TextareaType::class, [
                'label' => 'Zona de intervención',
                'attr' => [
                    'placeholder' => 'Describe tu zona geográfica de intervención (barrios, ciudades, radio en km...)',
                    'rows' => 3,
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false,
                'help' => 'Ej: "Madrid Centro, Chamartín y Salamanca" o "Radio de 10km alrededor de Barcelona"'
            ])
            ->add('hourlyRate', MoneyType::class, [
                'label' => 'Tarifa por hora (€)',
                'currency' => 'EUR',
                'attr' => [
                    'placeholder' => '15.00',
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false,
                'help' => 'Indica tu tarifa horaria bruta'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Caregiver::class,
        ]);
    }
}
