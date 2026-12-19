<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Une carte « Informations & modalités » (entrée du champ JSON Formation::$informations).
 */
class FormationInformationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('icone', TextType::class, [
                'label' => 'Icône',
                'required' => false,
                'help' => 'Nom d\'une icône lucide, par exemple CalendarDays, Clock, MapPin, Award.',
            ])
            ->add('titre', TextType::class, [
                'label' => 'Titre',
                'attr' => ['placeholder' => 'Horaires de cours'],
                'constraints' => [new NotBlank(message: 'Le titre de la carte ne peut pas être vide.')],
            ])
            ->add('texte', TextareaType::class, [
                'label' => 'Texte',
                'required' => false,
            ])
            ->add('details', CollectionType::class, [
                'label' => 'Lignes détaillées',
                'help' => 'Optionnel : lignes avec badge sous le titre, par exemple Préformation · 210 h · dates.',
                'entry_type' => FormationInformationDetailType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'required' => false,
                // Nom distinct de « __name__ » : sinon l'ajout d'une carte remplacerait aussi l'index des lignes
                'prototype_name' => '__detail__',
            ])
        ;
    }
}
