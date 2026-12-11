<?php
namespace Barryvdh\Form\Tests\Types;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class AddressFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('street', TextType::class, [
                'required' => true,
            ])
            ->add('city', TextType::class, [
                'required' => false,
            ])
        ;
    }
}
