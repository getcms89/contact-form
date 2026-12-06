<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Infrastructure;

use App\Content\Contracts\DynamicBlockType;
use App\Content\Contracts\EditorBlockProvider;
use App\Plugins\Contracts\PluginContribution;
use App\Shared\Error\UserFacingError;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.document_block_type')]
#[AutoconfigureTag('app.editor_block_provider')]
final readonly class ContactBlock implements DynamicBlockType, EditorBlockProvider, PluginContribution
{
    public function name(): string
    {
        return 'contact.form';
    }

    public function pluginId(): string
    {
        return 'contact-form';
    }

    public function maxInstances(): int
    {
        return 1;
    }

    public function normalize(array $settings): array
    {
        if ([] !== $settings) {
            throw new UserFacingError('Contact forms use the plugin’s shared settings.');
        }

        return [];
    }

    public function blocks(): array
    {
        return [[
            'name' => $this->name(), 'plugin' => $this->pluginId(), 'label' => 'Contact form', 'glyph' => '✉',
            'description' => 'A visitor contact form. Messages are saved in your private inbox.',
            'keywords' => 'contact message email form', 'maxInstances' => 1, 'defaults' => [], 'fields' => [],
        ]];
    }
}
