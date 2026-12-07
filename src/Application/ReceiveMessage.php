<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Application;

use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\ContactForm\Domain\Submission;
use Cms89\ContactForm\Domain\SubmissionRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class ReceiveMessage
{
    public function __construct(private PluginManager $plugins, private SubmissionRepository $submissions)
    {
    }

    public function __invoke(string $name, string $email, string $message): Submission
    {
        if (!$this->plugins->isEnabled('contact-form')) {
            throw new NotFoundHttpException();
        }
        $submission = new Submission($name, $email, $message);
        $this->submissions->save($submission);

        return $submission;
    }
}
