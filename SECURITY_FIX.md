# 🔒 Correction de sécurité - Secrets exposés

## ✅ Problème résolu

Les fichiers `.env` et `.env.dev` contenant des secrets (APP_SECRET) ont été retirés du dépôt Git.

## 🔧 Actions effectuées

1. ✅ Ajout de `.env` et `.env.dev` au `.gitignore`
2. ✅ Suppression de ces fichiers du dépôt Git (mais conservés localement)
3. ✅ Création d'un fichier `.env.example` comme template
4. ✅ Commit de sécurité créé

## 📝 Fichiers modifiés

- `.gitignore` → Ajout de `.env` et `.env.dev`
- `.env.example` → Nouveau fichier template (peut être commité)
- `.env` et `.env.dev` → Retirés du dépôt mais toujours présents localement

## ⚠️ Important

### Si vous avez déjà poussé sur GitHub/GitLab

Les secrets sont toujours dans l'historique Git. Pour les supprimer complètement :

1. **Générer un nouveau APP_SECRET** :
   ```bash
   php bin/console secrets:generate-secret
   ```

2. **Mettre à jour votre `.env.local`** avec le nouveau secret

3. **Optionnel : Réécrire l'historique Git** (si le repo est privé) :
   ```bash
   git filter-branch --force --index-filter "git rm --cached --ignore-unmatch .env .env.dev" --prune-empty --tag-name-filter cat -- --all
   ```

### Si le repo est public

1. **Considérez les secrets comme compromis**
2. **Générez de nouveaux secrets** immédiatement
3. **Révoquez tous les tokens/API keys** qui étaient dans ces fichiers

## 🛡️ Bonnes pratiques

- ✅ `.env.local` est déjà dans `.gitignore` (bon)
- ✅ `.env.example` peut être commité (pas de secrets)
- ✅ Ne jamais commiter de fichiers contenant des secrets
- ✅ Utiliser des variables d'environnement ou Symfony Secrets

## 📚 Documentation

Consultez `.env.example` pour voir quelles variables sont nécessaires.

