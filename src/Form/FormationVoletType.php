<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\FormationVolet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

/**
 * Un volet du programme, dans le formulaire EasyAdmin d'une formation.
 */
class FormationVoletType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('position', IntegerType::class, [
                'label' => 'Ordre',
                'empty_data' => '0',
                'attr' => ['min' => 0],
            ])
            ->add('libelleOnglet', TextType::class, [
                'label' => 'Libellé de l\'onglet',
                'attr' => ['placeholder' => 'Design & Conception'],
            ])
            ->add('titre', TextType::class, [
                'label' => 'Titre',
                'attr' => ['placeholder' => 'Conception & Principes Fondamentaux du Design'],
            ])
            ->add('icone', TextType::class, [
                'label' => 'Icône',
                'required' => false,
                'help' => 'Nom d\'une icône lucide, par exemple PenTool.',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('misEnAvant', CheckboxType::class, [
                'label' => 'Mettre en avant (onglet de couleur différente)',
                'required' => false,
            ])
            ->add('badge', TextType::class, [
                'label' => 'Badge',
                'required' => false,
                'attr' => ['placeholder' => 'Module Exclusif CF2M'],
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Photo du volet',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => false,
                'help' => 'Photo affichée à droite du volet (format paysage conseillé). JPEG, PNG ou WebP, 5 Mo maximum.',
            ])
            ->add('elements', CollectionType::class, [
                'label' => 'Éléments',
                'entry_type' => FormationVoletElementType::class,
                'allow_add' => true,
                'allow_delete' => true,
                // Nom distinct de « __name__ » : sinon l'ajout d'un volet remplacerait aussi l'index des éléments
                'prototype_name' => '__element__',
            ])
            ->add('matieres', CollectionType::class, [
                'label' => 'Cours généraux et matières',
                'entry_type' => TextType::class,
                'entry_options' => ['label' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'required' => false,
                'prototype_name' => '__matiere__',
            ])
            ->add('logiciels', CollectionType::class, [
                'label' => 'Logiciels et outils',
                'entry_type' => FormationVoletLogicielType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'required' => false,
                'prototype_name' => '__logiciel__',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => FormationVolet::class]);
    }
}
