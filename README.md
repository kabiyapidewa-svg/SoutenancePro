# SoutenancePro

Application web de gestion des soutenances de fin d'etudes developpee avec Symfony 7.

## Technologies
- PHP 8.2
- Symfony 7.4
- Doctrine ORM
- SQLite
- Twig

## Installation

### Prerequis
- PHP >= 8.2
- Composer
- Symfony CLI

### Etapes

1. Cloner le depot
git clone https://github.com/kabiyapidewa-svg/SoutenancePro.git
cd SoutenancePro

2. Installer les dependances
composer install

3. Configurer la base de donnees
Dans le fichier .env, verifier que DATABASE_URL pointe vers SQLite :
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"

4. Creer la base de donnees et executer les migrations
php bin/console doctrine:migrations:migrate

5. Lancer le serveur
symfony server:start

6. Acceder a l'application
http://127.0.0.1:8000

## Comptes par defaut
Admin : admin@soutenancepro.com / Admin@2026

## Fonctionnalites
- Authentification avec gestion des roles (Admin, Enseignant)
- Gestion des etudiants (CRUD)
- Gestion des enseignants (CRUD)
- Gestion des salles (CRUD)
- Programmation des soutenances avec detection des conflits
- Tableaux de bord adaptes aux roles