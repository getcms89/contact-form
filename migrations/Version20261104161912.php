<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Migrations;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261104161912 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the contact form plugin inbox.';
    }

    public function up(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql('CREATE TABLE plugin_contact_submissions (name VARCHAR(120) NOT NULL, email VARCHAR(180) NOT NULL, message CLOB NOT NULL, created_at DATETIME NOT NULL, read_at DATETIME DEFAULT NULL, id VARCHAR(32) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX contact_received ON plugin_contact_submissions (created_at, id)');
    }

    public function down(Schema $schema): void
    {
        if (!$this->platform instanceof SQLitePlatform) {
            return; // Other databases get this schema from the baseline migration.
        }
        $this->addSql('DROP TABLE plugin_contact_submissions');
    }
}
