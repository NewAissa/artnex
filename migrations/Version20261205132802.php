<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205132802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `cast` (id INT AUTO_INCREMENT NOT NULL, full_name VARCHAR(255) NOT NULL, salary NUMERIC(10, 2) NOT NULL, nationality VARCHAR(100) NOT NULL, specialty VARCHAR(100) NOT NULL, image VARCHAR(255) DEFAULT NULL, show_id INT NOT NULL, INDEX IDX_12B8B9F6D0C1FC64 (show_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `show` (id INT AUTO_INCREMENT NOT NULL, film_name VARCHAR(255) NOT NULL, image VARCHAR(255) DEFAULT NULL, appeared_at DATE NOT NULL, genre VARCHAR(255) NOT NULL, story LONGTEXT NOT NULL, type VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE `cast` ADD CONSTRAINT FK_12B8B9F6D0C1FC64 FOREIGN KEY (show_id) REFERENCES `show` (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `cast` DROP FOREIGN KEY FK_12B8B9F6D0C1FC64');
        $this->addSql('DROP TABLE `cast`');
        $this->addSql('DROP TABLE `show`');
    }
}
