<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Form;

use Symfony\Component\Validator\Constraints as Assert;

final class ContactInput
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 120)]
        public string $name = '',
        #[Assert\NotBlank]
        #[Assert\Email]
        #[Assert\Length(max: 180)]
        public string $email = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 10000)]
        public string $message = '',
        public string $website = '',
    ) {
    }
}
