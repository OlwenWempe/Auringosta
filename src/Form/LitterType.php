<?php

namespace App\Form;

use App\Entity\Dog;
use App\Entity\Litter;
use App\Entity\Wedding;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LitterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date')
            ->add('wedding_id', EntityType::class, [
                'class' => Wedding::class,
                'choice_label' => 'id',
            ])
            ->add('dog_id', EntityType::class, [
                'class' => Dog::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Litter::class,
        ]);
    }
}
