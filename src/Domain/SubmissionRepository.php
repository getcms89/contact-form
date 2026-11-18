<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Domain;

interface SubmissionRepository
{
    public function save(Submission $submission): void;

    public function find(string $id): ?Submission;

    /** @return list<Submission> */
    public function latest(int $offset, int $limit, bool $unreadOnly = false): array;

    public function count(bool $unreadOnly = false): int;
}
