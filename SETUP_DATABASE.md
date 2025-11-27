# Configuration de la base de données

## Problème résolu

J'ai corrigé la configuration Doctrine et créé un fichier `.env.local` par défaut.

## Étapes pour configurer votre base de données

### 1. Modifier le fichier `.env.local`

Le fichier `.env.local` a été créé avec une configuration par défaut. **Modifiez-le** avec vos identifiants MySQL :

```env
DATABASE_URL="mysql://root:VotreMotDePasse@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

**Remplacez :**
- `root` par votre nom d'utilisateur MySQL (généralement `root`)
- `VotreMotDePasse` par votre mot de passe MySQL (laissez vide si pas de mot de passe : `root:@`)
- `elearning` par le nom de votre base de données (ou laissez tel quel)

### 2. Vérifier que MySQL est démarré

Assurez-vous que votre serveur MySQL (XAMPP, WAMP, ou MySQL standalone) est démarré.

### 3. Créer la base de données

```bash
php bin/console doctrine:database:create
```

### 4. Créer les tables

```bash
php bin/console doctrine:schema:update --force
```

## Exemples de configuration

### Sans mot de passe MySQL
```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

### Avec mot de passe MySQL
```env
DATABASE_URL="mysql://root:monmotdepasse@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

### Avec un autre utilisateur
```env
DATABASE_URL="mysql://monuser:monmotdepasse@127.0.0.1:3306/elearning?serverVersion=8.0&charset=utf8mb4"
```

### Port différent (par défaut 3306)
```env
DATABASE_URL="mysql://root:@127.0.0.1:3307/elearning?serverVersion=8.0&charset=utf8mb4"
```

## Dépannage

### Erreur "could not find driver"
Si vous obtenez cette erreur, vérifiez que l'extension PDO MySQL est activée dans votre `php.ini` :
- Ouvrez `C:\xampp\php\php.ini`
- Cherchez `;extension=pdo_mysql`
- Décommentez la ligne (enlevez le `;`)
- Redémarrez votre serveur web

### Erreur "Access denied"
- Vérifiez votre nom d'utilisateur et mot de passe MySQL
- Vérifiez que MySQL est démarré

### Erreur "Unknown database"
- Créez d'abord la base de données manuellement dans phpMyAdmin ou MySQL :
```sql
CREATE DATABASE elearning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

