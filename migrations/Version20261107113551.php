<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Migrations;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Index;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/** Index-only refinement of the generated SQLite diff, preserving inbox rows. */
final class Version20261107113551 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Index unread contact messages for workspace review counts.';
    }

    public function up(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql($this->connection->getDatabasePlatform()->getCreateIndexSQL(
            new Index('contact_unread', ['read_at']), 'plugin_contact_submissions',
        ));
    }

    public function down(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql($this->connection->getDatabasePlatform()->getDropIndexSQL('contact_unread', 'plugin_contact_submissions'));
    }
}
