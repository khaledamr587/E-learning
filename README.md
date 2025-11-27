# Plateforme E-Learning

Plateforme d'apprentissage en ligne avec gestion multi-profils (Guest, Étudiant, Professeur, Administrateur).

## Prérequis

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Symfony CLI (optionnel)

## Installation

1. **Installer les dépendances**
```bash
composer install
```

2. **Configurer la base de données**

Créez un fichier `.env.local` à la racine du projet avec :
```env
DATABASE_URL="mysql://root:password@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

Remplacez `root`, `password`, et `elearning` par vos propres identifiants.

3. **Créer la base de données**
```bash
php bin/console doctrine:database:create
```

4. **Créer les tables**
```bash
php bin/console doctrine:schema:update --force
```

Ou avec les migrations :
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

5. **Créer un utilisateur administrateur (optionnel)**

Vous pouvez créer un utilisateur via l'interface d'inscription ou utiliser cette commande :
```bash
php bin/console app:create-admin
```

Ou manuellement via SQL :
```sql
INSERT INTO utilisateur (email, mot_de_passe, nom, prenom, role) 
VALUES ('admin@example.com', '$2y$13$...', 'Admin', 'Admin', 'ROLE_ADMIN');
```

## Démarrage

1. **Lancer le serveur Symfony**
```bash
symfony server:start
```

Ou avec PHP intégré :
```bash
php -S localhost:8000 -t public
```

2. **Accéder à l'application**
Ouvrez votre navigateur sur : `http://localhost:8000`

## Comptes de test

- **Guest** : `guest / guest` (à créer via l'interface)
- **Étudiant** : Créer via l'interface d'inscription
- **Professeur** : Créer via l'interface d'inscription ou par l'admin
- **Administrateur** : Créer manuellement ou via l'interface

## Structure des rôles

### Guest (Invité)
- Consulter les formations publiques
- S'inscrire à une formation
- Payer une formation

### Étudiant
- Consulter son profil
- Voir ses matières et cours
- Suivre des cours et séances en ligne
- Voir ses absences
- Messagerie avec professeurs
- Consulter les annonces
- Consulter ses paiements

### Professeur
- Gérer son profil
- Ajouter/supprimer des cours
- Ajouter des ressources
- Marquer les absences
- Lancer des séances en ligne
- Gérer la messagerie
- Consulter/publier des annonces

### Administrateur
- Gérer matières, étudiants, professeurs
- Valider les inscriptions aux formations publiques
- Consulter statistiques
- Gérer les paiements
- Publier annonces globales

## Technologies utilisées

- Symfony 7.4
- Doctrine ORM
- Twig
- Bootstrap 5
- MySQL

## Notes

- Les mots de passe sont hashés avec bcrypt
- La sécurité XSS est gérée par Twig (échappement automatique)
- Les requêtes SQL sont protégées par Doctrine (protection SQL Injection)

