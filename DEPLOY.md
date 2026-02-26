# 🚀 Guide de Déploiement QueridoHijo

Guide complet pour déployer l'application avec les scripts automatisés.

## 📋 Prérequis

- Git configuré avec accès au repository
- Docker et Docker Compose installés
- `.env.local` configuré correctement
- Accès SSH au serveur de production

## 🎯 Workflow de déploiement

### 1. Créer un tag git

Sur votre machine de développement :

```bash
# Créer un tag avec le numéro de version
git tag -a v1.0.0 -m "Release version 1.0.0"

# Pousser le tag sur le remote
git push origin v1.0.0

# Voir tous les tags
git tag -l
```

### 2. Déployer sur le serveur

Sur le serveur de production :

```bash
# Se connecter au serveur
ssh user@queridohijo.es

# Aller dans le répertoire du projet
cd /home/ubuntu/Projects/queridohijo

# Déployer le nouveau tag
./deploy.sh v1.0.0
```

## 📜 Scripts disponibles

### `deploy.sh` - Déploiement automatisé

Déploie l'application sur un tag git spécifique.

**Usage :**
```bash
./deploy.sh <git-tag>
```

**Exemple :**
```bash
./deploy.sh v1.0.0
```

**Ce que fait le script :**

1. ✅ **Backup** de la base de données actuelle
2. ✅ **Arrêt** des containers Docker
3. ✅ **Fetch** des tags depuis le remote
4. ✅ **Vérification** que le tag existe
5. ✅ **Stash** des changements locaux éventuels
6. ✅ **Checkout** du tag
7. ✅ **Vérification** des fichiers critiques
8. ✅ **Build** de l'image Docker (--no-cache)
9. ✅ **Démarrage** des containers
10. ✅ **Healthcheck** de l'application
11. ✅ **Migrations** de la base de données
12. ✅ **Vidage** du cache Symfony
13. ✅ **Vérification** des permissions
14. ✅ **Healthcheck final** (app + DB)
15. ✅ **Nettoyage** des anciens backups (garde les 10 derniers)

**En cas d'erreur :**
- Rollback automatique vers la version précédente
- Backup DB conservé pour restauration manuelle

### `rollback.sh` - Rollback rapide

Revient rapidement à une version précédente.

**Usage :**
```bash
./rollback.sh <git-tag-ou-commit>
```

**Exemples :**
```bash
# Rollback vers un tag spécifique
./rollback.sh v1.0.0

# Rollback vers le commit précédent
./rollback.sh HEAD~1

# Rollback vers un commit spécifique
./rollback.sh abc123
```

**Ce que fait le script :**
1. Demande confirmation
2. Arrête les containers
3. Checkout du tag/commit
4. Rebuild de l'image
5. Redémarrage
6. Migrations + cache

## 🔄 Workflow complet de release

### Sur votre machine locale

```bash
# 1. Développement terminé, tests passés
git status
git add .
git commit -m "Feature: nouvelle fonctionnalité"

# 2. Push sur master
git push origin master

# 3. Créer un tag de version
git tag -a v1.2.0 -m "Release 1.2.0 - Ajout fonctionnalité X"
git push origin v1.2.0

# 4. Optionnel : créer une release GitHub
# Via l'interface GitHub ou avec gh CLI
gh release create v1.2.0 --title "v1.2.0" --notes "Release notes..."
```

### Sur le serveur de production

```bash
# 1. Se connecter
ssh user@votre-serveur.com

# 2. Aller dans le projet
cd /home/ubuntu/Projects/queridohijo

# 3. Déployer
./deploy.sh v1.2.0

# 4. Vérifier
curl https://queridohijo.es
docker compose logs -f app

# 5. Si problème : rollback immédiat
./rollback.sh v1.1.0
```

## 🐛 Dépannage

### Le déploiement échoue au build Docker

```bash
# Voir les logs complets
docker compose build 2>&1 | tee build.log

# Vérifier les fichiers
ls -la Dockerfile docker-compose.yml .env.local

# Nettoyer et retry
docker system prune -a
./deploy.sh v1.0.0
```

### Les migrations échouent

```bash
# Entrer dans le container
docker compose exec app bash

# Voir le status des migrations
php bin/console doctrine:migrations:status

# Exécuter manuellement
php bin/console doctrine:migrations:migrate

# Rollback d'une migration
php bin/console doctrine:migrations:execute --down VERSION
```

### L'application ne répond pas après déploiement

```bash
# Voir les logs
docker compose logs -f app

# Vérifier les erreurs PHP
docker compose exec app tail -f /var/www/html/var/log/prod.log

# Vérifier Apache
docker compose exec app tail -f /var/log/apache2/error.log

# Vérifier les permissions
docker compose exec app ls -la /var/www/html/var

# Rollback
./rollback.sh v1.0.0
```

### Restaurer un backup de base de données

```bash
# Lister les backups
ls -lh backups/db_backup_*.sql.gz

# Restaurer un backup spécifique
gunzip < backups/db_backup_20251011_120000_before_v1.2.0.sql.gz | \
  docker compose exec -T db mysql -u queridohijo -p queridohijo
```

## 📊 Monitoring post-déploiement

### Checklist après déploiement

```bash
# 1. Vérifier que l'app répond
curl -I https://queridohijo.es

# 2. Vérifier les containers
docker compose ps

# 3. Vérifier les logs (pas d'erreurs)
docker compose logs --tail=50 app | grep -i error

# 4. Tester une page clé
curl https://queridohijo.es/iniciar-sesion

# 5. Vérifier l'espace disque
df -h
docker system df

# 6. Vérifier la version déployée
git describe --tags
```

### Logs à surveiller

```bash
# Logs application en temps réel
docker compose logs -f app

# Logs base de données
docker compose logs -f db

# Logs Apache
docker compose exec app tail -f /var/log/apache2/error.log

# Logs Symfony
docker compose exec app tail -f /var/www/html/var/log/prod.log
```

## 🔐 Sécurité

### Bonnes pratiques

- ✅ **Ne jamais** commiter `.env.local` (contient des secrets)
- ✅ **Toujours** créer un backup DB avant déploiement
- ✅ **Tester** en staging avant production
- ✅ **Versionner** avec des tags sémantiques (v1.2.3)
- ✅ **Documenter** les changements dans les release notes
- ✅ **Monitorer** les logs après déploiement

### Gestion des backups

Les backups sont automatiquement créés dans `backups/` :
- Format : `db_backup_YYYYMMDD_HHMMSS_before_vX.Y.Z.sql.gz`
- Conservation : 10 derniers backups
- Nettoyage automatique des anciens

**Backup manuel :**
```bash
docker compose exec -T db mysqldump -u queridohijo -p queridohijo | \
  gzip > backups/manual_backup_$(date +%Y%m%d_%H%M%S).sql.gz
```

## 📈 Stratégie de versioning

Nous utilisons le **Semantic Versioning** (SemVer) :

- **v1.0.0** : Version majeure (breaking changes)
- **v1.1.0** : Version mineure (nouvelles fonctionnalités)
- **v1.1.1** : Patch (bug fixes)

**Exemples :**
```bash
# Bug fix
git tag -a v1.0.1 -m "Fix: correction bug de connexion"

# Nouvelle fonctionnalité
git tag -a v1.1.0 -m "Feature: ajout système de paiement"

# Breaking change
git tag -a v2.0.0 -m "Breaking: refonte complète de l'API"
```

## 🚦 Environnements

### Production
- **Serveur** : queridohijo.es
- **Branch** : master
- **Tags** : v1.x.x (versions stables uniquement)
- **Déploiement** : Via `deploy.sh`

### Staging (optionnel)
- **Serveur** : staging.queridohijo.es
- **Branch** : develop
- **Tags** : v1.x.x-rc1, v1.x.x-beta
- **Déploiement** : Via `deploy.sh`

## 📞 Support

**En cas de problème critique en production :**

1. **Rollback immédiat** : `./rollback.sh vX.Y.Z`
2. **Consulter les logs** : `docker compose logs -f`
3. **Vérifier le status** : `docker compose ps`
4. **Contacter l'équipe** : Slack #tech-support

**Ressources :**
- [README.docker.md](README.docker.md) - Documentation Docker complète
- [QUICKSTART.docker.md](QUICKSTART.docker.md) - Guide rapide
- Logs : `/var/www/html/var/log/`

## ✅ Checklist de déploiement

Avant chaque déploiement :

- [ ] Code testé localement
- [ ] Tests passés (si configurés)
- [ ] `.env.local` à jour sur le serveur
- [ ] Migrations testées
- [ ] Tag git créé et poussé
- [ ] Release notes rédigées
- [ ] Équipe notifiée
- [ ] Backup automatique avant déploiement (géré par script)
- [ ] Monitoring actif pendant 10 min après déploiement

Après chaque déploiement :

- [ ] Application accessible
- [ ] Aucune erreur dans les logs
- [ ] Fonctionnalités clés testées
- [ ] Base de données OK
- [ ] Performance normale
- [ ] SSL valide
- [ ] Tag git confirmé : `git describe --tags`

---

**📝 Note** : Ce guide sera mis à jour au fur et à mesure de l'évolution du projet.

*Dernière mise à jour : 11 octobre 2025*
