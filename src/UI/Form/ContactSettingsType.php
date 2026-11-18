<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class ContactSettingsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('heading', TextType::class, ['label' => 'Form heading', 'empty_data' => '', 'attr' => ['maxlength' => 120]])
            ->add('introduction', TextareaType::class, ['label' => 'Introduction', 'empty_data' => '', 'required' => false, 'attr' => ['maxlength' => 500, 'rows' => 3]])
            ->add('buttonLabel', TextType::class, ['label' => 'Send button label', 'empty_data' => '', 'attr' => ['maxlength' => 120]])
            ->add('successMessage', TextareaType::class, ['label' => 'Confirmation message', 'empty_data' => '', 'attr' => ['maxlength' => 500, 'rows' => 3]])
            ->add('version', HiddenType::class, [
                'mapped' => false, 'data' => (string) $options['version'],
                'constraints' => [new Assert\NotBlank(), new Assert\Regex('/^[0-9]{1,9}$/D')],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ContactSettingsInput::class, 'csrf_token_id' => 'cms89_contact_settings', 'version' => 0]);
        $resolver->setAllowedTypes('version', 'int');
    }
}
