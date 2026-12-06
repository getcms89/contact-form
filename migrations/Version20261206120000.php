<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Migrations;

use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Creates the contact form schema in one step on PostgreSQL and MySQL.
 *
 * SQLite installs reach the same schema through the earlier migrations, which only run
 * on SQLite. Later migrations of this plugin must run on every supported database.
 */
final class Version20261206120000 extends AbstractMigration
{
    private const POSTGRESQL = [
        'CREATE TABLE plugin_contact_submissions (name VARCHAR(120) NOT NULL, email VARCHAR(180) NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, read_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, id VARCHAR(32) NOT NULL, PRIMARY KEY (id))',
        'CREATE INDEX contact_received ON plugin_contact_submissions (created_at, id)',
        'CREATE INDEX contact_unread ON plugin_contact_submissions (read_at)',
    ];

    private const MYSQL = [
        'CREATE TABLE plugin_contact_submissions (name VARCHAR(120) NOT NULL, email VARCHAR(180) NOT NULL, message LONGTEXT NOT NULL, created_at DATETIME NOT NULL, read_at DATETIME DEFAULT NULL, id VARCHAR(32) NOT NULL, INDEX contact_received (created_at, id), INDEX contact_unread (read_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`',
    ];

    /** Dropped in this order, so no table goes before one that references it. */
    private const TABLES = [
        'plugin_contact_submissions',
    ];

    public function getDescription(): string
    {
        return 'Create the contact form schema on PostgreSQL and MySQL';
    }

    public function up(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite builds this schema through the earlier migrations.
        }
        $this->abortIf(!$this->platform instanceof PostgreSQLPlatform && !$this->platform instanceof AbstractMySQLPlatform, 'CMS89 supports SQLite, PostgreSQL and MySQL.');

        foreach ($this->platform instanceof PostgreSQLPlatform ? self::POSTGRESQL : self::MYSQL as $sql) {
            $this->addSql($sql);
        }
    }

    public function down(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite removes this schema through the earlier migrations.
        }

        foreach (self::TABLES as $table) {
            $this->addSql('DROP TABLE '.$table);
        }
    }

    public function isTransactional(): bool
    {
        // MySQL commits after every DDL statement, so a surrounding transaction cannot roll it back.
        return !$this->platform instanceof AbstractMySQLPlatform;
    }
}
