<?php

declare(strict_types=1);

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Une ligne détaillée d'une carte « Informations & modalités » (exemple : « Préformation » · 210 h · dates).
 */
class FormationInformationDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('libelle', TextType::class, [
                'label' => 'Libellé',
                'attr' => ['placeholder' => 'Préformation'],
                'constraints' => [new NotBlank(message: 'Le libellé ne peut pas être vide.')],
            ])
            ->add('badge', TextType::class, [
                'label' => 'Badge',
                'required' => false,
                'attr' => ['placeholder' => '210 h'],
            ])
            ->add('texte', TextType::class, [
                'label' => 'Texte',
                'required' => false,
                'attr' => ['placeholder' => '4 janvier → 12 février 2027 · poser les bases'],
            ])
        ;
    }
}
