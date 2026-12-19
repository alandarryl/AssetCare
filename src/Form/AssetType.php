<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Asset;
use App\Enum\AssetStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AssetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'Code inventaire',
                'attr' => ['placeholder' => 'EX: INV-LAP-099'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Nom de l\'équipement',
                'attr' => ['placeholder' => 'Station de travail / Caméra / Serveur'],
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Catégorie',
                'choices' => [
                    'Informatique' => 'Informatique',
                    'Infrastructure' => 'Infrastructure',
                    'Réseau' => 'Réseau',
                    'Médical' => 'Médical',
                    'Logistique' => 'Logistique',
                ],
            ])
            ->add('location', TextType::class, [
                'label' => 'Localisation',
                'attr' => ['placeholder' => 'Bâtiment A - Salle 102'],
            ])
            ->add('status', EnumType::class, [
                'label' => 'Statut opérationnel',
                'class' => AssetStatus::class,
                'choice_label' => static fn (AssetStatus $status): string => $status->label(),
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Notes / Maintenance',
                'required' => false,
                'attr' => ['rows' => 3],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asset::class,
        ]);
    }
}