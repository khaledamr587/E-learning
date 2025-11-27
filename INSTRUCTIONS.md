# Instructions de démarrage - Plateforme E-Learning

## Étapes pour démarrer le projet

### 1. Installer les dépendances
```bash
composer install
```

### 2. Configurer la base de données

Créez un fichier `.env.local` à la racine du projet :

```env
DATABASE_URL="mysql://root:VotreMotDePasse@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

**Important** : Remplacez :
- `root` par votre nom d'utilisateur MySQL
- `VotreMotDePasse` par votre mot de passe MySQL
- `elearning` par le nom de votre base de données (ou laissez tel quel)

### 3. Créer la base de données

```bash
php bin/console doctrine:database:create
```

### 4. Créer les tables

```bash
php bin/console doctrine:schema:update --force
```

### 5. Lancer le serveur

**Option 1 - Avec Symfony CLI (recommandé) :**
```bash
symfony server:start
```

**Option 2 - Avec PHP intégré :**
```bash
php -S localhost:8000 -t public
```

### 6. Accéder à l'application

Ouvrez votre navigateur sur : **http://localhost:8000**

## Créer votre premier compte

1. Allez sur **http://localhost:8000/register**
2. Remplissez le formulaire d'inscription
3. Choisissez le rôle (Étudiant ou Professeur)
4. Connectez-vous avec vos identifiants

## Créer un compte Administrateur

Pour créer un administrateur, vous avez deux options :

### Option 1 : Via SQL
```sql
INSERT INTO utilisateur (email, mot_de_passe, nom, prenom, role) 
VALUES ('admin@example.com', '$2y$13$VotreHashIci', 'Admin', 'Admin', 'ROLE_ADMIN');
```

Pour générer le hash du mot de passe, utilisez :
```bash
php bin/console security:hash-password
```

### Option 2 : Modifier un utilisateur existant
```sql
UPDATE utilisateur SET role = 'ROLE_ADMIN' WHERE email = 'votre@email.com';
```

## Routes principales

- `/` - Page d'accueil (redirige vers formations ou dashboard)
- `/login` - Connexion
- `/register` - Inscription
- `/dashboard` - Tableau de bord (selon le rôle)
- `/formations` - Liste des formations publiques
- `/admin` - Interface administrateur
- `/professeur` - Interface professeur
- `/etudiant` - Interface étudiant

## Fonctionnalités par rôle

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

## Dépannage

### Erreur de connexion à la base de données
- Vérifiez que MySQL est démarré
- Vérifiez les identifiants dans `.env.local`
- Vérifiez que la base de données existe

### Erreur "Class not found"
```bash
composer dump-autoload
```

### Erreur de cache
```bash
php bin/console cache:clear
```

### Réinitialiser la base de données
```bash
php bin/console doctrine:schema:drop --force
php bin/console doctrine:schema:update --force
```

