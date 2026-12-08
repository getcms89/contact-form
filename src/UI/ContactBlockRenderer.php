<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI;

use Cms89\Cms\Content\Contracts\BlockPresentation;
use Cms89\Cms\Content\Contracts\DynamicBlockRenderer;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\ContactForm\UI\Form\ContactInput;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Form\FormInterface;

#[AutoconfigureTag('app.document_block_renderer')]
final readonly class ContactBlockRenderer implements DynamicBlockRenderer
{
    public const string NAME = 'contact.form';

    public function __construct(private PluginManager $plugins, private ContactFormView $forms)
    {
    }

    public function name(): string
    {
        return self::NAME;
    }

    public function present(array $settings, array $context): BlockPresentation
    {
        $preview = (bool) ($context['mediaPreview'] ?? false);
        $page = $context['pageSlug'] ?? null;
        // Messages are sent from a page: elsewhere, such as in a post, the form has nowhere to return to.
        if (!$this->plugins->isEnabled('contact-form') || (!$preview && !is_string($page))) {
            return new BlockPresentation('@Cms89ContactForm/unavailable.html.twig', []);
        }

        return $this->view($this->forms->form($preview ? null : $page));
    }

    /** @param FormInterface<ContactInput> $form */
    public function view(FormInterface $form): BlockPresentation
    {
        return new BlockPresentation('@Cms89ContactForm/form.html.twig', [
            'settings' => $this->plugins->settings('contact-form'),
            'contact_form' => $form->createView(), 'preview' => $form->isDisabled(),
        ]);
    }
}
