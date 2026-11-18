<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => $options['identity_locked'] ? 'Username' : 'Your name', 'empty_data' => '', 'disabled' => $options['identity_locked'],
                'help' => $options['identity_locked'] ? 'Your signed-in username is used for this message.' : null,
                'attr' => ['maxlength' => 120, 'autocomplete' => $options['identity_locked'] ? 'nickname' : 'name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email address', 'empty_data' => '', 'disabled' => $options['identity_locked'],
                'help' => $options['identity_locked'] ? 'Your signed-in account email is used for replies.' : null,
                'attr' => ['maxlength' => 180, 'autocomplete' => 'email'],
            ])
            ->add('message', TextareaType::class, ['label' => 'Your message', 'empty_data' => '', 'attr' => ['maxlength' => 10000, 'rows' => 6]])
            ->add('website', TextType::class, [
                'label' => 'Leave this field empty', 'required' => false, 'empty_data' => '',
                'row_attr' => ['class' => 'contact-form-trap', 'aria-hidden' => 'true'],
                'attr' => ['tabindex' => '-1', 'autocomplete' => 'off'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ContactInput::class, 'csrf_token_id' => 'cms89_contact_form', 'identity_locked' => false]);
        $resolver->setAllowedTypes('identity_locked', 'bool');
    }

    public function getBlockPrefix(): string
    {
        return 'contact';
    }
}
