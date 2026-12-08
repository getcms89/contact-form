<?php

declare(strict_types=1);

namespace Cms89\ContactForm\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

/**
 * The contact form no longer has its own page, so its heading and introduction go: the page
 * holding the form says what it wants around it.
 */
final class Version20261208120000 extends AbstractMigration
{
    private const array OLD_SETTINGS = ['heading', 'introduction'];

    public function getDescription(): string
    {
        return 'Remove the contact page heading and introduction from the contact form settings';
    }

    public function up(Schema $schema): void
    {
        $json = $this->connection->fetchOne('SELECT settings FROM plugin_states WHERE id = ?', ['contact-form']);
        $settings = false === $json ? null : json_decode((string) $json, true);
        if (!is_array($settings)) {
            return;
        }
        $kept = array_diff_key($settings, array_flip(self::OLD_SETTINGS));
        if ($kept !== $settings) {
            $this->addSql('UPDATE plugin_states SET settings = ? WHERE id = ?', [(object) $kept, 'contact-form'], [Types::JSON, Types::STRING]);
        }
    }

    public function down(Schema $schema): void
    {
        // The form works without them; the old contact page would show its default heading again.
    }
}
