<?php

namespace App\Form\Registration;

use App\Entity\Caregiver;
use App\Service\ConfigService;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CaregiverStep2Type extends AbstractType
{
    public function __construct(
        private ConfigService $configService
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $services = $this->configService->getServices();
        $serviceChoices = array_combine($services, $services);

        $builder
            ->add('bio', TextareaType::class, [
                'label' => 'Preséntate',
                'attr' => [
                    'placeholder' => 'Habla de tu trayectoria, tu motivación, tu enfoque con las personas mayores...',
                    'rows' => 5,
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false,
                'help' => 'Esta presentación será visible en tu perfil público'
            ])
            ->add('yearsOfExperience', IntegerType::class, [
                'label' => 'Años de experiencia',
                'attr' => [
                    'placeholder' => 'Ej: 5',
                    'min' => 0,
                    'class' => 'w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent'
                ],
                'required' => false
            ])
            ->add('services', ChoiceType::class, [
                'label' => 'Servicios ofrecidos',
                'choices' => $serviceChoices,
                'multiple' => true,
                'expanded' => true,
                'attr' => [
                    'class' => 'space-y-2'
                ],
                'required' => false
            ])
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
