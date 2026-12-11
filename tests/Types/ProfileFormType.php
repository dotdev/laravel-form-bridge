<?php
namespace Barryvdh\Form\Tests\Types;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class ProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
            ])
            ->add('contact', FormType::class, [
                'required' => false,
            ])
            ->add('gender', ChoiceType::class, [
                'choices' => ['Female' => 'f', 'Male' => 'm'],
                'expanded' => true,
                'required' => false,
            ])
        ;

        $builder->get('contact')
            ->add('email', TextType::class, [
                'required' => false,
                'rules' => 'email',
            ])
            ->add('address', AddressFormType::class, [
                'required' => false,
            ])
        ;
    }
}
