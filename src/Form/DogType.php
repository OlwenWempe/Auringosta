<?php

namespace App\Form;

use App\Entity\Dog;
use App\Entity\DogClass;
use App\Entity\Wedding;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DogType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('gender')
            ->add('description')
            ->add('for_sale')
            ->add('status')
            ->add('price')
            ->add('allowed_to_display')
            ->add('father_id', EntityType::class, [
                'class' => Dog::class,
                'choice_label' => 'id',
            ])
            ->add('father', EntityType::class, [
                'class' => Dog::class,
                'choice_label' => 'id',
            ])
            ->add('mother_id', EntityType::class, [
                'class' => Dog::class,
                'choice_label' => 'id',
            ])
            ->add('mother', EntityType::class, [
                'class' => Dog::class,
                'choice_label' => 'id',
            ])
            ->add('wedding', EntityType::class, [
                'class' => Wedding::class,
                'choice_label' => 'id',
            ])
            ->add('female_wedding', EntityType::class, [
                'class' => Wedding::class,
                'choice_label' => 'id',
            ])
            ->add('DogClass', EntityType::class, [
                'class' => DogClass::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Dog::class,
        ]);
    }
}
