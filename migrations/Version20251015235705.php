<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251015235705 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout de la table Category et de la colonne category_id dans Article';
    }

    public function up(Schema $schema): void
    {
        // Création de la table Category
        $this->addSql('CREATE TABLE category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description CLOB)');

        // Ajout de la colonne category_id à la table article
        $this->addSql('ALTER TABLE article ADD category_id INTEGER NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // Supprimer la colonne category_id et la table category
        $this->addSql('ALTER TABLE article DROP COLUMN category_id');
        $this->addSql('DROP TABLE category');
    }
}
