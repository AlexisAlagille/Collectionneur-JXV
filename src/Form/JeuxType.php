<?php

namespace App\Form;

use App\Entity\Console;
use App\Entity\Editeur;
use App\Entity\Etat;
use App\Entity\Jeux;
use App\Entity\TypeJeu;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class JeuxType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre du jeu',
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir le titre du jeu.'),
                    new Length(max: 255, maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères.'),
                ],
            ])
            ->add('typeJeu', EntityType::class, [
                'label' => 'Genre',
                'class' => TypeJeu::class,
                'choice_label' => 'nomType',
                'placeholder' => 'Sélectionner un genre',
                'constraints' => [
                    new NotBlank(message: 'Veuillez sélectionner un genre.'),
                ],
            ])
            ->add('editeur', EntityType::class, [
                'label' => 'Éditeur',
                'class' => Editeur::class,
                'choice_label' => 'nomEditeur',
                'placeholder' => 'Sélectionner un éditeur',
                'required' => false,
            ])
            ->add('consoles', EntityType::class, [
                'label' => 'Plateformes',
                'class' => Console::class,
                'choice_label' => 'nomConsole',
                'multiple' => true,
                'expanded' => true,
                'by_reference' => false,
                'required' => false,
                'query_builder' => static fn (EntityRepository $repository): QueryBuilder => $repository
                    ->createQueryBuilder('console')
                    ->orderBy('console.nomConsole', 'ASC'),
            ])
            ->add('etats', EntityType::class, [
                'label' => 'États',
                'class' => Etat::class,
                'choice_label' => 'libelleEtat',
                'multiple' => true,
                'expanded' => true,
                'by_reference' => false,
                'query_builder' => static fn (EntityRepository $repository): QueryBuilder => $repository
                    ->createQueryBuilder('etat')
                    ->andWhere('LOWER(etat.libelleEtat) != :excludedState')
                    ->setParameter('excludedState', 'console')
                    ->orderBy('etat.libelleEtat', 'ASC'),
            ])
        ;

        foreach ([
            'prixBrocante' => 'Prix en brocante (€)',
            'prixMarche' => 'Prix du marché (€)',
        ] as $field => $label) {
            $builder->add($field, NumberType::class, [
                'label' => $label,
                'input' => 'string',
                'scale' => 2,
                'html5' => true,
                'attr' => ['min' => '0', 'step' => '0.01'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un prix.'),
                ],
            ]);
        }

        $builder
            ->add('anneeSortie', TextType::class, [
                'label' => 'Année de sortie',
                'mapped' => false,
                'required' => false,
                'data' => $options['data'] instanceof Jeux && $options['data']->getAnneeSortie() !== null
                    ? sprintf('%04d', $options['data']->getAnneeSortie())
                    : '',
                'constraints' => [
                    new Regex(
                        pattern: '/^(?!0000$)[0-9]{4}$/',
                        message: 'Veuillez saisir une année sur quatre chiffres.',
                    ),
                ],
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Remplacer la jaquette',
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
            'data_class' => Jeux::class,
        ]);
    }
}
