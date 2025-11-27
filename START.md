# Guide de démarrage rapide

## 1. Installer les dépendances
```bash
composer install
```

## 2. Configurer la base de données

Créez un fichier `.env.local` à la racine avec :
```env
DATABASE_URL="mysql://root:VotreMotDePasse@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

## 3. Créer la base de données et les tables
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
```

## 4. Lancer le serveur
```bash
symfony server:start
```
ou
```bash
php -S localhost:8000 -t public
```

## 5. Accéder à l'application
Ouvrez : http://localhost:8000

## 6. Créer votre premier compte
- Allez sur `/register` pour créer un compte
- Choisissez le rôle (Étudiant ou Professeur)
- Pour créer un Admin, modifiez directement la base de données ou utilisez l'interface admin une fois connecté

## Routes principales
- `/login` - Connexion
- `/register` - Inscription
- `/dashboard` - Tableau de bord (redirige selon le rôle)
- `/formations` - Formations publiques (accessible sans connexion)
- `/admin` - Interface administrateur
- `/professeur` - Interface professeur
- `/etudiant` - Interface étudiant

