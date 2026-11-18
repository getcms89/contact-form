<?php

declare(strict_types=1);

namespace Cms89\ContactForm\UI\Http;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class InboxQuery
{
    public function __construct(
        #[Assert\Positive]
        #[Assert\LessThanOrEqual(100000)]
        public int $page = 1,
        #[Assert\Choice(choices: ['all', 'unread'])]
        public string $status = 'all',
    ) {
    }
}
