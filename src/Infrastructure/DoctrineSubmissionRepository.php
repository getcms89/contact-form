<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Infrastructure;

use Cms89\ContactForm\Domain\Submission;
use Cms89\ContactForm\Domain\SubmissionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(SubmissionRepository::class)]
final readonly class DoctrineSubmissionRepository implements SubmissionRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function save(Submission $submission): void
    {
        $this->em->persist($submission);
        $this->em->flush();
    }

    public function find(string $id): ?Submission
    {
        return $this->em->find(Submission::class, $id);
    }

    public function latest(int $offset, int $limit, bool $unreadOnly = false): array
    {
        return $this->em->getRepository(Submission::class)->findBy($unreadOnly ? ['readAt' => null] : [], ['createdAt' => 'DESC', 'id' => 'DESC'], $limit, $offset);
    }

    public function count(bool $unreadOnly = false): int
    {
        return $this->em->getRepository(Submission::class)->count($unreadOnly ? ['readAt' => null] : []);
    }
}
