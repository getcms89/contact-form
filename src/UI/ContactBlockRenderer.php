<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI;

use Cms89\Cms\Content\Contracts\BlockPresentation;
use Cms89\Cms\Content\Contracts\DynamicBlockRenderer;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.document_block_renderer')]
final readonly class ContactBlockRenderer implements DynamicBlockRenderer
{
    public function __construct(private PluginManager $plugins, private ContactFormView $forms)
    {
    }

    public function name(): string
    {
        return 'contact.form';
    }

    public function present(array $settings, array $context): BlockPresentation
    {
        if (!$this->plugins->isEnabled('contact-form')) {
            return new BlockPresentation('@Cms89ContactForm/unavailable.html.twig', []);
        }
        $form = $this->forms->form($context['mediaPreview'] ?? false);

        return new BlockPresentation('@Cms89ContactForm/form.html.twig', [
            'settings' => $this->plugins->settings('contact-form'),
            'contact_form' => $form->createView(), 'preview' => $form->isDisabled(),
        ]);
    }
}
