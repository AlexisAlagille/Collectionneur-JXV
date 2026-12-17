<?php

namespace App\Form;

use App\Entity\Console;
use App\Entity\Etat;
use App\Entity\Fabricant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class ConsoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomConsole', TextType::class, [
                'label' => 'Nom de la console',
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir le nom de la console.'),
                    new Length(max: 100, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.'),
                ],
            ])
            ->add('typeConsole', ChoiceType::class, [
                'label' => 'Type',
                'choices' => [
                    'Salon' => 'Salon',
                    'Portable' => 'Portable',
                    'Hybride' => 'Hybride',
                ],
                'placeholder' => 'Sélectionner',
                'required' => false,
            ])
            ->add('fabricant', EntityType::class, [
                'class' => Fabricant::class,
                'choice_label' => 'nomFabricant',
                'placeholder' => 'Sélectionner un fabricant',
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Veuillez sélectionner un fabricant.'),
                ],
            ])
            ->add('anneeSortie', TextType::class, [
                'label' => 'Année de sortie',
                'mapped' => false,
                'required' => false,
                'data' => $options['data'] instanceof Console && $options['data']->getAnneeSortie() !== null
                    ? sprintf('%04d', $options['data']->getAnneeSortie())
                    : '',
                'constraints' => [
                    new Regex(
                        pattern: '/^(?!0000$)[0-9]{4}$/',
                        message: 'Veuillez saisir une année sur quatre chiffres.',
                    ),
                ],
            ])
            ->add('etat', EntityType::class, [
                'class' => Etat::class,
                'choice_label' => 'libelleEtat',
                'multiple' => true,
                'expanded' => true,
                'mapped' => false,
                'attr' => [
                    'class' => 'console-add-state-options',
                ],
                'query_builder' => static fn (EntityRepository $repository): QueryBuilder => $repository
                    ->createQueryBuilder('etat')
                    ->andWhere('LOWER(etat.libelleEtat) != :excludedState')
                    ->setParameter('excludedState', 'jeu')
                    ->orderBy('etat.libelleEtat', 'ASC'),
                'constraints' => [
                    new NotBlank(message: 'Veuillez sélectionner au moins un état.'),
                ],
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Image de la console',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Veuillez sélectionner une image JPG, PNG ou WebP.',
                        maxSizeMessage: 'L’image ne peut pas dépasser {{ limit }} {{ suffix }}.',
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Console::class,
        ]);
    }
}
