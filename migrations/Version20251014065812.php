<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Removes the Customer table and related foreign keys from Sale
 */
final class Version20251014065812 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove Customer table and related foreign keys from Sale table';
    }

    public function up(Schema $schema): void
    {
        // Drop foreign keys referencing customer
        $this->addSql('ALTER TABLE sale DROP FOREIGN KEY IF EXISTS FK_E54BC0059395C3F3');

        // Drop index related to customer_id
        $this->addSql('DROP INDEX IF EXISTS IDX_E54BC0059395C3F3 ON sale');

        // Drop customer_id column from sale table
        $this->addSql('ALTER TABLE sale DROP COLUMN IF EXISTS customer_id');

        // Finally, drop the customer table itself
        $this->addSql('DROP TABLE IF EXISTS customer');
    }

    public function down(Schema $schema): void
    {
        // Optional: recreate the table if you ever rollback
        $this->addSql('
            CREATE TABLE customer (
                id INT AUTO_INCREMENT NOT NULL,
                name VARCHAR(255) NOT NULL,
                address LONGTEXT NOT NULL,
                created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        ');
    }
}
