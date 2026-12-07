<?php

namespace App\Form;

use App\Entity\Show;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ShowType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('filmName', TextType::class, [
                'label' => 'Production name',
                'constraints' => [
                    new NotBlank(message: 'Please enter the production name.'),
                    new Length(max: 255),
                ],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type',
                'placeholder' => 'Select a type',
                'choices' => [
                    'Movie' => 'Movie',
                    'Short Movie' => 'Short Movie',
                    'Series' => 'Series',
                    'Limited Series' => 'Limited Series',
                    'Microseries' => 'Microseries',
                ],
                'constraints' => [
                    new NotBlank(message: 'Please select a production type.'),
                ],
            ])
            ->add('image', FileType::class, [
                'label' => 'Poster image (JPG, PNG or WEBP, max 2 MB)',
                'mapped' => false,  
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Please upload a valid image (JPG, PNG or WEBP).',
                    ),
                ],
            ])
            ->add('appearedAt', DateType::class, [
                'widget' => 'single_text',
                'html5' => false,
                'format' => 'dd/MM/yyyy',
                'attr' => [
                    'class' => 'js-artnex-datepicker',
                    'placeholder' => 'dd/mm/yyyy',
                    'autocomplete' => 'off',
                ],
            ])
            ->add('genre', TextType::class, [
                'label' => 'Genre',
                'constraints' => [
                    new NotBlank(message: 'Please enter the genre.'),
                    new Length(max: 255),
                ],
            ])
            ->add('story', TextareaType::class, [
                'label' => 'Synopsis',
                'attr' => ['rows' => 6],
                'constraints' => [
                    new NotBlank(message: 'Please enter the synopsis.'),
                    new Length(min: 10, minMessage: 'The synopsis must contain at least {{ limit }} characters.'),
                ],
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Save',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Show::class,
        ]);
    }
}