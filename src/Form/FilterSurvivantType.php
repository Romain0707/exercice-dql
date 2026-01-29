<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\Race;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilterSurvivantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('puissance', RangeType::class, [
                'label_attr' => [
                    'id' => 'label_puissance'
                ],
                'label' => 'Puissance :',
                'attr' => [
                    'min' => 0,
                    'max' => 50,
                    'class' => 'puissance'
                ],
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'expanded' => true,
                'choice_label' => 'class_name',
                'multiple' => true,
            ])
            ->add('race', EntityType::class, [
                'class' => Race::class,
                'choice_label' => 'race_name',
                'placeholder' => "Toutes",
                'required' => false
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Rechercher'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            //
        ]);
    }
}
