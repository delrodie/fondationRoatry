<?php

namespace App\Form;

use App\Entity\Participant;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InscrptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class,[
                'attr' =>['class' => "form-control", 'autocomplete' =>"off"],
                'label' => 'Nom de famille'
            ])
            ->add('prenom', TextType::class,[
                'attr' =>['class' => "form-control", 'autocomplete' =>"off"],
                'label' => 'Prenoms'
            ])
            ->add('club', TextType::class,[
                'attr' =>['class' => "form-control", 'autocomplete' =>"off"],
                'label' => 'Nom du club'
            ])
            ->add('poste', TextType::class,[
                'attr' =>['class' => "form-control", 'autocomplete' =>"off"],
                'label' => 'Poste occupé dans le club'
            ])
            ->add('contact', TelType::class,[
                'attr' =>['class' => "form-control", 'autocomplete' =>"off"],
                'label' => 'Contact WhatsApp'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Participant::class,
        ]);
    }
}
