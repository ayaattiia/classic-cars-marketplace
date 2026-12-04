<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203165355 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_voiture (user_id INT NOT NULL, voiture_id INT NOT NULL, INDEX IDX_B1EF9F05A76ED395 (user_id), INDEX IDX_B1EF9F05181A8BA (voiture_id), PRIMARY KEY (user_id, voiture_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE user_voiture ADD CONSTRAINT FK_B1EF9F05A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_voiture ADD CONSTRAINT FK_B1EF9F05181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_voiture DROP FOREIGN KEY FK_B1EF9F05A76ED395');
        $this->addSql('ALTER TABLE user_voiture DROP FOREIGN KEY FK_B1EF9F05181A8BA');
        $this->addSql('DROP TABLE user_voiture');
    }
}
