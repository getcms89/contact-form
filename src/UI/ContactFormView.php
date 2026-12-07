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

    public function form(bool $preview = false): FormInterface
    {
        $preview = $preview || $this->theme->get()->preview;
        $signedIn = null !== $this->identity->id();
        $data = new ContactInput(
            name: $signedIn ? $this->identity->username() ?? '' : '',
            email: $signedIn ? $this->identity->email() ?? '' : '',
        );

        return $this->forms->create(ContactType::class, $data, [
            'method' => 'POST', 'action' => $this->urls->generate('contact_form'),
            'disabled' => $preview, 'csrf_protection' => !$preview, 'identity_locked' => $signedIn,
        ]);
    }
}
