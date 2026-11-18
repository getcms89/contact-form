<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Form;

use Symfony\Component\Validator\Constraints as Assert;

final class ContactSettingsInput
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $heading = '',
        #[Assert\Length(max: 500)]
        public string $introduction = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $buttonLabel = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 500)]
        public string $successMessage = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'heading' => $this->heading, 'introduction' => $this->introduction,
            'buttonLabel' => $this->buttonLabel, 'successMessage' => $this->successMessage,
        ];
    }
}
