# QueridoHijo - Déploiement Docker

Guide complet pour déployer QueridoHijo en production avec Docker.

## 📋 Prérequis

- Docker Engine 20.10+
- Docker Compose 2.0+
- Un reverse proxy (Nginx/Traefik) pour gérer le SSL en amont
- Minimum 2GB RAM disponible
- 10GB d'espace disque

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone <votre-repo> queridohijo
cd queridohijo
```

### 2. Configuration de l'environnement

```bash
# Copier le fichier d'exemple
cp .env.example .env.local

# Éditer avec vos vraies valeurs
nano .env.local
```

**Variables importantes à configurer :**

```env
# Générer un secret aléatoire de 32 caractères
APP_SECRET=$(openssl rand -hex 32)

# Votre domaine
DEFAULT_URI=https://queridohijo.es

# Base de données (utilisez queridohijo-db comme host pour Docker)
DATABASE_URL="mysql://queridohijo:YOUR_PASSWORD@queridohijo-db:3306/queridohijo?serverVersion=8.0&charset=utf8mb4"

# Mots de passe MySQL forts
MYSQL_ROOT_PASSWORD=<votre-password-root-fort>
MYSQL_PASSWORD=<votre-password-user-fort>

# Configuration Mailer ou Brevo
BREVO_API_KEY=your_brevo_api_key
BREVO_SENDER_EMAIL=your@email.com
BREVO_SENDER_NAME="QueridoHijo"

# Google Places API
GOOGLE_PLACES_API_KEY=your_actual_api_key

# Stripe
STRIPE_PUBLIC_KEY_PROD=pk_live_...
STRIPE_SECRET_KEY_PROD=sk_live_...
```

### 3. Build et démarrage

```bash
# Build de l'image
docker-compose build

# Démarrer les services
docker-compose up -d

# Vérifier les logs
docker-compose logs -f app
```

### 4. Vérification

```bash
# Vérifier que les services sont up
docker-compose ps

# Tester l'application
curl http://localhost:8080
```

L'application devrait être accessible sur **http://localhost:8080**

## 🔧 Configuration du Reverse Proxy

### Exemple avec Nginx

Créer `/etc/nginx/sites-available/queridohijo.es` :

```nginx
server {
    listen 80;
    server_name queridohijo.es www.queridohijo.es;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name queridohijo.es www.queridohijo.es;

    # Certificats SSL (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/queridohijo.es/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/queridohijo.es/privkey.pem;

    # Configuration SSL moderne
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Headers de sécurité
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Logs
    access_log /var/log/nginx/queridohijo_access.log;
    error_log /var/log/nginx/queridohijo_error.log;

    # Proxy vers l'application Docker
    location / {
        proxy_pass http://localhost:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header X-Forwarded-Port $server_port;

        # Timeouts
        proxy_connect_timeout 60s;
        proxy_send_timeout 60s;
        proxy_read_timeout 60s;
    }

    # Uploads size
    client_max_body_size 20M;
}
```

Activer le site :

```bash
sudo ln -s /etc/nginx/sites-available/queridohijo.es /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Obtenir un certificat SSL avec Let's Encrypt

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d queridohijo.es -d www.queridohijo.es
```

### Exemple avec Traefik (docker-compose)

Si vous utilisez Traefik, ajoutez ces labels au service `app` :

```yaml
labels:
  - "traefik.enable=true"
  - "traefik.http.routers.queridohijo.rule=Host(`queridohijo.es`)"
  - "traefik.http.routers.queridohijo.entrypoints=websecure"
  - "traefik.http.routers.queridohijo.tls.certresolver=letsencrypt"
  - "traefik.http.services.queridohijo.loadbalancer.server.port=80"
```

## 📦 Commandes utiles

### Gestion des conteneurs

```bash
# Démarrer
docker-compose up -d

# Arrêter
docker-compose down

# Redémarrer
docker-compose restart

# Rebuild après modifications du code
docker-compose down
docker-compose build --no-cache
docker-compose up -d

# Voir les logs
docker-compose logs -f
docker-compose logs -f app
docker-compose logs -f db

# Entrer dans le conteneur app
docker-compose exec app bash

# Entrer dans MySQL
docker-compose exec db mysql -u queridohijo -p
```

### Base de données

```bash
# Exécuter les migrations
docker-compose exec app php bin/console doctrine:migrations:migrate

# Créer une migration
docker-compose exec app php bin/console make:migration

# Voir le status des migrations
docker-compose exec app php bin/console doctrine:migrations:status

# Dump de la base de données
docker-compose exec db mysqldump -u queridohijo -p queridohijo > backup_$(date +%Y%m%d_%H%M%S).sql

# Restaurer une base de données
docker-compose exec -T db mysql -u queridohijo -p queridohijo < backup.sql
```

### Cache et maintenance

```bash
# Vider le cache
docker-compose exec app php bin/console cache:clear

# Rebuild CSS
docker-compose exec app npm run build:css

# Voir les routes
docker-compose exec app php bin/console debug:router

# Voir la configuration
docker-compose exec app php bin/console debug:config

# Vérifier les services
docker-compose exec app php bin/console debug:container
```

## 🔄 Mise à jour de l'application

```bash
# 1. Arrêter l'application
docker-compose down

# 2. Pull les dernières modifications
git pull origin master

# 3. Rebuild l'image (seulement si Dockerfile ou dépendances modifiés)
docker-compose build --no-cache

# 4. Redémarrer
docker-compose up -d

# 5. Exécuter les migrations si nécessaire
docker-compose exec app php bin/console doctrine:migrations:migrate --no-interaction

# 6. Vider le cache
docker-compose exec app php bin/console cache:clear

# 7. Vérifier les logs
docker-compose logs -f app
```

## 💾 Backups

### Backup automatique de la base de données

Créer un script `/opt/scripts/backup-queridohijo.sh` :

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/queridohijo"
DATE=$(date +%Y%m%d_%H%M%S)

# Créer le répertoire si nécessaire
mkdir -p $BACKUP_DIR

# Backup de la base de données
docker-compose -f /path/to/queridohijo/docker-compose.yml exec -T db \
  mysqldump -u queridohijo -p$MYSQL_PASSWORD queridohijo | \
  gzip > $BACKUP_DIR/db_backup_${DATE}.sql.gz

# Garder seulement les 30 derniers backups
find $BACKUP_DIR -name "db_backup_*.sql.gz" -mtime +30 -delete

echo "Backup completed: $BACKUP_DIR/db_backup_${DATE}.sql.gz"
```

Rendre exécutable et ajouter au cron :

```bash
chmod +x /opt/scripts/backup-queridohijo.sh

# Ajouter au crontab (backup quotidien à 2h du matin)
crontab -e
# Ajouter :
0 2 * * * /opt/scripts/backup-queridohijo.sh >> /var/log/queridohijo-backup.log 2>&1
```

### Backup des uploads

```bash
# Backup manuel
tar -czf uploads_backup_$(date +%Y%m%d).tar.gz \
  public/uploads/ \
  public/certifications/ \
  public/identity_documents/

# Script automatique dans le cron
0 3 * * 0 tar -czf /var/backups/queridohijo/uploads_$(date +\%Y\%m\%d).tar.gz -C /path/to/queridohijo public/uploads/ public/certifications/ public/identity_documents/
```

## 🐛 Dépannage

### L'application ne démarre pas

```bash
# Vérifier les logs détaillés
docker-compose logs app

# Vérifier les erreurs PHP
docker-compose exec app tail -f /var/www/html/var/log/prod.log

# Vérifier les logs Apache
docker-compose exec app tail -f /var/log/apache2/error.log
```

### Problèmes de base de données

```bash
# Vérifier que MySQL est démarré
docker-compose ps db

# Tester la connexion
docker-compose exec db mysqladmin ping -h localhost -u root -p

# Voir les logs MySQL
docker-compose logs db

# Entrer dans MySQL pour debug
docker-compose exec db mysql -u root -p
```

### Problèmes de permissions

```bash
# Depuis le conteneur
docker-compose exec app chown -R www-data:www-data /var/www/html/var
docker-compose exec app chown -R www-data:www-data /var/www/html/public/uploads
docker-compose exec app chmod -R 775 /var/www/html/var

# Si montage volume depuis l'hôte
sudo chown -R 33:33 var/  # 33 = UID de www-data
sudo chown -R 33:33 public/uploads/
sudo chown -R 33:33 public/certifications/
sudo chown -R 33:33 public/identity_documents/
```

### Rebuild complet si problèmes persistants

```bash
# Stop et cleanup complet
docker-compose down -v

# Nettoyer les images
docker system prune -a

# Rebuild from scratch
docker-compose build --no-cache
docker-compose up -d
```

### Base de données corrompue

```bash
# ⚠️ ATTENTION: PERTE DE DONNÉES

# Stop et supprimer le volume
docker-compose down -v
docker volume rm queridohijo_mysql-data

# Recréer
docker-compose up -d

# Restaurer depuis backup
docker-compose exec -T db mysql -u queridohijo -p queridohijo < backup.sql
```

## 📊 Monitoring

### Healthchecks

```bash
# App healthcheck
curl -f http://localhost:8080/ || echo "App down"

# Database healthcheck
docker-compose exec db mysqladmin ping -h localhost -u root -p || echo "DB down"

# Status des conteneurs
docker-compose ps
```

### Logs en temps réel

```bash
# Tous les services
docker-compose logs -f

# Seulement l'app avec timestamps
docker-compose logs -f --timestamps app

# Dernières 100 lignes
docker-compose logs --tail=100 app
```

### Ressources utilisées

```bash
# Stats en temps réel
docker stats queridohijo-app queridohijo-db

# Espace disque utilisé
docker system df

# Taille des volumes
docker volume ls
du -sh /var/lib/docker/volumes/queridohijo_mysql-data
```

## 🔐 Sécurité

### Checklist de production

- [ ] **APP_SECRET** : Généré avec `openssl rand -hex 32`
- [ ] **Mots de passe MySQL** : Forts et uniques (16+ caractères)
- [ ] **SSL/HTTPS** : Activé via reverse proxy avec certificat valide
- [ ] **Firewall** : Port 3307 (MySQL) accessible uniquement en local
- [ ] **Backups** : Automatisés et testés régulièrement
- [ ] **Logs rotation** : Configurée pour éviter saturation disque
- [ ] **Updates** : Système et packages à jour
- [ ] **.env.local** : Non commité dans Git, permissions 600
- [ ] **Stripe** : Clés de production configurées correctement
- [ ] **Rate limiting** : Configuré sur le reverse proxy

### Protection du fichier .env.local

```bash
chmod 600 .env.local
chown $USER:$USER .env.local
```

### Rotation des logs

Créer `/etc/logrotate.d/queridohijo` :

```
/path/to/queridohijo/var/log/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    missingok
    create 0640 www-data www-data
    sharedscripts
    postrotate
        docker-compose -f /path/to/queridohijo/docker-compose.yml exec app php bin/console cache:pool:clear cache.global_clearer > /dev/null 2>&1 || true
    endscript
}
```

## 📈 Performance

### Monitoring des performances

```bash
# Status Opcache
docker-compose exec app php -r "print_r(opcache_get_status());"

# Temps de réponse
time curl -s http://localhost:8080/ > /dev/null

# Profiling avec Blackfire (si installé)
docker-compose exec app blackfire curl http://localhost/
```

### Optimisations appliquées

Le Dockerfile inclut déjà ces optimisations :
- ✅ **Opcache** activé et optimisé pour production
- ✅ **Autoloader** optimisé (classmap authoritative)
- ✅ **Cache Symfony** pré-warmed au démarrage
- ✅ **Assets** compilés dans l'image
- ✅ **Composer** avec `--no-dev --optimize-autoloader`

## 🌍 Variables d'environnement

Toutes les variables sont dans `.env.local` :

| Variable | Description | Exemple |
|----------|-------------|---------|
| `APP_ENV` | Environnement Symfony | `prod` |
| `APP_SECRET` | Secret Symfony (32 chars) | généré avec openssl |
| `DEFAULT_URI` | URL de base | `https://queridohijo.es` |
| `DATABASE_URL` | URL MySQL Docker | `mysql://user:pass@queridohijo-db:3306/db` |
| `MYSQL_ROOT_PASSWORD` | Password root MySQL | mot de passe fort |
| `MYSQL_PASSWORD` | Password user MySQL | mot de passe fort |
| `BREVO_API_KEY` | Clé API Brevo | de votre compte Brevo |
| `GOOGLE_PLACES_API_KEY` | Clé Google Places | de Google Cloud Console |
| `STRIPE_*` | Clés Stripe | de votre compte Stripe |

## 📞 Troubleshooting rapide

| Problème | Solution |
|----------|----------|
| Container ne démarre pas | `docker-compose logs app` |
| Erreur MySQL | `docker-compose logs db` |
| Permissions denied | `docker-compose exec app chown -R www-data:www-data /var/www/html/var` |
| Page blanche | Vérifier `/var/www/html/var/log/prod.log` |
| CSS non chargé | `docker-compose exec app npm run build:css` |
| Migration fails | Vérifier `DATABASE_URL` dans `.env.local` |

## 📄 Support

Documentation :
- [Guide de démarrage rapide](QUICKSTART.docker.md)
- [README principal](README.md)

En cas de problème :
1. Consultez les logs : `docker-compose logs -f`
2. Vérifiez `.env.local`
3. Testez la connexion DB
4. Vérifiez les permissions

## 📝 Licence

Propriétaire - QueridoHijo © 2025
