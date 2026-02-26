# 🔒 Guide de gestion des permissions

Guide pour diagnostiquer et corriger les problèmes de permissions dans le container app.

## 🚨 Symptômes de problèmes de permissions

- Erreurs 500 dans l'application
- Logs Symfony contenant "Permission denied"
- Cache Symfony ne se génère pas
- Impossible d'uploader des fichiers
- Logs Apache/PHP vides ou inaccessibles

## 🔍 Diagnostic rapide

### Sur le serveur de production

```bash
# 1. Vérifier les permissions
./check_permissions.sh
```

Le script vérifie automatiquement :
- ✅ Les répertoires critiques existent
- ✅ Les permissions sont correctes (775)
- ✅ Le propriétaire est www-data:www-data
- ✅ Test d'écriture réel dans var/
- ✅ État des volumes montés

**Code de sortie :**
- `0` : Aucun problème
- `> 0` : Nombre de problèmes détectés

### Exemple de sortie

```
================================================
ℹ️  🔍 Diagnostic des permissions - Container App
================================================

✅ Container app est démarré

📋 Utilisateur Apache dans le container:
USER       PID %CPU %MEM    VSZ   RSS TTY      STAT START   TIME COMMAND
www-data     1  0.0  0.1 223352 24536 ?        Ss   10:00   0:01 apache2

📁 Permissions des répertoires critiques:

Checking /var/www/html/var ... ✅ OK (775 www-data:www-data)
Checking /var/www/html/var/cache ... ✅ OK (775 www-data:www-data)
Checking /var/www/html/var/log ... ✅ OK (775 www-data:www-data)
Checking /var/www/html/public/uploads ... ✅ OK (775 www-data:www-data)
Checking /var/www/html/public/certifications ... ✅ OK (775 www-data:www-data)
Checking /var/www/html/public/identity_documents ... ✅ OK (775 www-data:www-data)

✍️  Test d'écriture dans var/:
✅ Écriture OK dans var/

================================================
✅ Aucun problème de permissions détecté
================================================
```

## 🔧 Correction automatique

### Sur le serveur de production

```bash
# Mode production (permissions 775)
./fix_permissions.sh

# Mode développement (permissions 777 - plus permissif)
./fix_permissions.sh --dev
```

**Ce que fait le script :**

1. ✅ Vérifie que le container app tourne
2. ✅ Crée les répertoires manquants
3. ✅ Change le propriétaire à `www-data:www-data`
4. ✅ Définit les permissions à `775` (ou `777` en mode dev)
5. ✅ Vide le cache Symfony proprement
6. ✅ Warmup du cache
7. ✅ Ajuste les permissions sur l'hôte
8. ✅ Test d'écriture final

### Exemple d'utilisation

```bash
cd /home/ubuntu/Projects/queridohijo

# Diagnostic
./check_permissions.sh

# Si des problèmes sont détectés
./fix_permissions.sh

# Redémarrer l'application
docker compose restart app

# Vérifier que tout fonctionne
docker compose logs -f app
curl http://localhost:8080
```

## 📋 Permissions recommandées

### En production (RECOMMANDÉ)

```
Répertoire                             Propriétaire      Permissions
-------------------------------------------------------------------
/var/www/html/var                      www-data:www-data    775
/var/www/html/var/cache                www-data:www-data    775
/var/www/html/var/log                  www-data:www-data    775
/var/www/html/public/uploads           www-data:www-data    775
/var/www/html/public/certifications    www-data:www-data    775
/var/www/html/public/identity_documents www-data:www-data   775
```

**Pourquoi 775 ?**
- Propriétaire (www-data) : rwx (7)
- Groupe (www-data) : rwx (7)
- Autres : r-x (5)

Cela permet à Apache/PHP (qui tourne sous www-data) de lire/écrire/exécuter, tout en limitant l'accès pour les autres utilisateurs.

### En développement (pour débugger)

```
Répertoire                             Permissions
---------------------------------------------------
Tous les répertoires ci-dessus            777
```

**⚠️ Attention** : Les permissions 777 sont **DANGEREUSES en production** ! Utilisez-les uniquement en développement local.

## 🚑 Correction manuelle

Si les scripts ne fonctionnent pas, correction manuelle :

```bash
# Dans le container app
docker compose exec app bash

# Créer les répertoires
mkdir -p /var/www/html/var/{cache,log}
mkdir -p /var/www/html/public/{uploads,certifications,identity_documents}

# Changer le propriétaire
chown -R www-data:www-data /var/www/html/var
chown -R www-data:www-data /var/www/html/public/uploads
chown -R www-data:www-data /var/www/html/public/certifications
chown -R www-data:www-data /var/www/html/public/identity_documents

# Définir les permissions
chmod -R 775 /var/www/html/var
chmod -R 775 /var/www/html/public/uploads
chmod -R 775 /var/www/html/public/certifications
chmod -R 775 /var/www/html/public/identity_documents

# Vider le cache
php bin/console cache:clear
php bin/console cache:warmup

# Sortir du container
exit

# Redémarrer
docker compose restart app
```

## 🐛 Problèmes courants

### Problème 1 : "Permission denied" dans var/cache

**Cause** : Le cache a été généré par root au lieu de www-data

**Solution :**
```bash
docker compose exec app rm -rf /var/www/html/var/cache/*
docker compose exec app chown -R www-data:www-data /var/www/html/var
docker compose restart app
```

### Problème 2 : Impossible d'uploader des fichiers

**Cause** : public/uploads n'est pas writable par www-data

**Solution :**
```bash
docker compose exec app chown -R www-data:www-data /var/www/html/public/uploads
docker compose exec app chmod -R 775 /var/www/html/public/uploads
```

### Problème 3 : Logs vides ou inaccessibles

**Cause** : var/log n'est pas writable par www-data

**Solution :**
```bash
docker compose exec app chown -R www-data:www-data /var/www/html/var/log
docker compose exec app chmod -R 775 /var/www/html/var/log
docker compose restart app
```

### Problème 4 : Les permissions se réinitialisent après redémarrage

**Cause** : Les volumes Docker gardent les permissions de l'hôte

**Solution :**
```bash
# Sur l'hôte
chmod -R 775 ./public/uploads
chmod -R 775 ./public/certifications
chmod -R 775 ./public/identity_documents
chmod -R 775 ./var

# Puis dans le container
./fix_permissions.sh
```

## 📊 Intégration avec le déploiement

Le script `deploy.sh` inclut déjà une étape de vérification des permissions :

```bash
# Ligne 222-225 dans deploy.sh
log_info "🔒 Vérification des permissions..."
docker compose exec -T app chown -R www-data:www-data /var/www/html/var
docker compose exec -T app chmod -R 775 /var/www/html/var
log_success "Permissions correctes"
```

Pour ajouter une vérification complète au déploiement, modifiez `deploy.sh` :

```bash
# Après la ligne 225
log_info "🔍 Diagnostic complet des permissions..."
./check_permissions.sh || log_warning "Problèmes de permissions détectés"
```

## ✅ Checklist de permissions

Après chaque déploiement :

- [ ] `docker compose exec app ls -la /var/www/html/var` → Propriétaire = www-data
- [ ] `docker compose exec app test -w /var/www/html/var && echo OK` → Affiche "OK"
- [ ] `docker compose logs app | grep -i "permission denied"` → Aucun résultat
- [ ] `./check_permissions.sh` → Exit code 0
- [ ] Upload d'un fichier dans l'application fonctionne
- [ ] Les logs se génèrent correctement

## 🔗 Ressources

- [Documentation Symfony - Permissions](https://symfony.com/doc/current/setup/file_permissions.html)
- [Docker - Managing data in containers](https://docs.docker.com/storage/volumes/)
- [DEPLOY.md](DEPLOY.md) - Guide de déploiement complet

---

**📝 Note** : Ces scripts sont conçus pour Docker Compose. Pour Kubernetes ou d'autres orchestrateurs, adaptez les commandes.

*Dernière mise à jour : 11 octobre 2025*
