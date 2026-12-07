<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Infrastructure;

use Cms89\Cms\Admin\Contracts\AttentionItem;
use Cms89\Cms\Admin\Contracts\AttentionProvider;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\ContactForm\Domain\SubmissionRepository;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('cms89.admin_attention')]
final readonly class InboxAttention implements AttentionProvider
{
    public function __construct(private SubmissionRepository $submissions, private PluginManager $plugins)
    {
    }

    public function items(): array
    {
        $count = $this->submissions->count(unreadOnly: true);
        if (0 === $count) {
            return [];
        }

        return [new AttentionItem(
            'contact-form.unread', 'Contact messages', $count,
            'admin_contact_form_inbox', ['status' => 'unread'],
            $this->plugins->isEnabled('contact-form')
                ? 'Read new messages sent through your contact form.'
                : 'Plugin disabled. These saved contact messages are still unread.',
            'admin_contact_form', 'contact-form',
        )];
    }
}
