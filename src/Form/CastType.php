<?php

namespace App\Form;

use App\Entity\Cast;
use App\Entity\Show;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

class CastType extends AbstractType
{
    /**
     * All specialties, grouped by department (used by the choice list).
     * No extra database table is needed: the value is stored as text in cast.specialty.
     */
    public const SPECIALTIES = [
        'Cast' => ['Actor', 'Actress'],
        'Direction' => ['Director', 'Assistant Director'],
        'Cinematography' => ['Cinematographer', 'Camera Operator', 'Photographer'],
        'Editing' => ['Film Editor', 'Assistant Editor'],
        'Sound' => ['Sound Designer', 'Soundtrack Composer', 'Sound Engineer'],

        'Production' => ['Producer', 'Executive Producer', 'Production Manager'],
        'Other' => ['Screenwriter', 'Costume Designer', 'Makeup Artist', 'Other'],
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $specialtyChoices = [];
        foreach (self::SPECIALTIES as $department => $specialties) {
            $specialtyChoices[$department] = array_combine($specialties, $specialties);
        }

        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Full name',
                'constraints' => [
                    new NotBlank(message: 'Please enter the full name.'),
                    new Length(max: 255),
                ],
            ])
            ->add('salary', NumberType::class, [
                'label' => 'Salary',
                'scale' => 2,
                'html5' => true,
                'attr' => ['min' => 0, 'step' => '0.01'],
                'constraints' => [
                    new NotBlank(message: 'Please enter the salary.'),
                    new PositiveOrZero(message: 'The salary cannot be negative.'),
                ],
            ])
            ->add('nationality', TextType::class, [
                'label' => 'Nationality',

                'constraints' => [
                    new NotBlank(message: 'Please enter the nationality.'),
                    new Length(max: 100),
                ],
            ])
            ->add('specialty', ChoiceType::class, [
                'label' => 'Specialty',
                'placeholder' => 'Select a specialty',
                'choices' => $specialtyChoices,
                'constraints' => [
                    new NotBlank(message: 'Please select a specialty.'),
                ],
            ])
            ->add('image', FileType::class, [
                'label' => 'Profile picture (JPG, PNG or WEBP, max 2 MB)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Please upload a valid image (JPG, PNG or WEBP).',
                    ),
                ],
            ]);

        
        if ($options['include_show']) {
            $builder->add('show', EntityType::class, [
                'class' => Show::class,
                'choice_label' => 'filmName',

                'label' => 'Production',
                'placeholder' => 'Select a production',
            ]);
        }

        $builder->add('save', SubmitType::class, [
            'label' => 'Save',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cast::class,
            'include_show' => false,
        ]);
        $resolver->setAllowedTypes('include_show', 'bool');
    }
}
