<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Domain;

use Cms89\Cms\Shared\Error\UserFacingError;

final class Submission
{
    private string $id;
    private string $name;
    private string $email;
    private string $message;
    private \DateTimeImmutable $createdAt;
    private ?\DateTimeImmutable $readAt = null;

    public function __construct(string $name, string $email, string $message)
    {
        $name = trim($name);
        $email = trim($email);
        $message = trim($message);
        if ('' === $name || mb_strlen($name) > 120 || preg_match('/[\r\n\x00]/', $name)) {
            throw new UserFacingError('Enter a name of up to 120 characters.');
        }
        if (mb_strlen($email) > 180 || false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new UserFacingError('Enter a valid email address.');
        }
        if ('' === $message || mb_strlen($message) > 10000 || str_contains($message, "\0")) {
            throw new UserFacingError('Enter a message of up to 10,000 characters.');
        }
        $this->id = bin2hex(random_bytes(16));
        $this->name = $name;
        $this->email = $email;
        $this->message = $message;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getReadAt(): ?\DateTimeImmutable
    {
        return $this->readAt;
    }

    public function markRead(): void
    {
        $this->readAt ??= new \DateTimeImmutable();
    }
}
