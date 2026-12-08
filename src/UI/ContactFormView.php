<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI;

use Cms89\Cms\Identity\Contracts\CurrentIdentity;
use Cms89\Cms\Themes\Contracts\CurrentTheme;
use Cms89\ContactForm\UI\Form\ContactInput;
use Cms89\ContactForm\UI\Form\ContactType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final readonly class ContactFormView
{
    public function __construct(
        private FormFactoryInterface $forms,
        private UrlGeneratorInterface $urls,
        private CurrentTheme $theme,
        private CurrentIdentity $identity,
    ) {
    }

    /**
     * The form on the page at $pageSlug. Without a page, as in editor and theme previews, it cannot send.
     * It posts to #contact-form, so a page shown again with what to fix opens at the form.
     */
    public function form(?string $pageSlug): FormInterface
    {
        $preview = null === $pageSlug || $this->theme->get()->preview;
        $signedIn = null !== $this->identity->id();
        $data = new ContactInput(
            name: $signedIn ? $this->identity->username() ?? '' : '',
            email: $signedIn ? $this->identity->email() ?? '' : '',
        );

        return $this->forms->create(ContactType::class, $data, [
            'method' => 'POST', 'action' => $preview ? '' : $this->urls->generate('contact_form', ['pageSlug' => $pageSlug, '_fragment' => 'contact-form']),
            'disabled' => $preview, 'csrf_protection' => !$preview, 'identity_locked' => $signedIn,
        ]);
    }
}
