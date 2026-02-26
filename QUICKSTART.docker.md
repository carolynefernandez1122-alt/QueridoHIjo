# 🚀 QueridoHijo - Démarrage Rapide Docker

Guide ultra-rapide pour démarrer l'application en production.

## ⚡ Installation en 5 minutes

### 1. Cloner et configurer

```bash
# Cloner le projet
git clone <your-repo> queridohijo
cd queridohijo

# Copier la configuration d'exemple
cp .env.example .env.local
```

### 2. Éditer les variables d'environnement

```bash
nano .env.local
```

**Variables à configurer absolument :**

```env
# 1. Secret Symfony (générer avec openssl)
APP_SECRET=$(openssl rand -hex 32)

# 2. Votre domaine
DEFAULT_URI=https://queridohijo.es

# 3. Base de données (⚠️ IMPORTANT: utilisez queridohijo-db comme host)
DATABASE_URL="mysql://queridohijo:VotreMotDePasse@queridohijo-db:3306/queridohijo?serverVersion=8.0&charset=utf8mb4"

# 4. Mots de passe MySQL (générer des mots de passe forts)
MYSQL_ROOT_PASSWORD=VotreMotDePasseRoot123!
MYSQL_PASSWORD=VotreMotDePasseUser456!

# 5. Email (Brevo)
BREVO_API_KEY=votre_cle_api_brevo
BREVO_SENDER_EMAIL=votre-email@domaine.com
BREVO_SENDER_NAME="QueridoHijo"

# 6. Google Places API
GOOGLE_PLACES_API_KEY=votre_cle_google_places

# 7. Stripe (mode production)
STRIPE_PUBLIC_KEY_PROD=pk_live_votre_cle_publique
STRIPE_SECRET_KEY_PROD=sk_live_votre_cle_secrete
```

**⚠️ Points critiques :**
- Le mot de passe dans `DATABASE_URL` doit correspondre à `MYSQL_PASSWORD`
- Utilisez **queridohijo-db** comme hostname MySQL (pas localhost)
- Générez des mots de passe forts (16+ caractères)

### 3. Lancer l'application

```bash
# Build de l'image Docker
docker-compose build

# Démarrer les conteneurs
docker-compose up -d

# Attendre que tout démarre (30 secondes)
sleep 30

# Vérifier les logs
docker-compose logs -f app
```

### 4. Vérifier que tout fonctionne

```bash
# Status des conteneurs
docker-compose ps

# Tester l'application
curl http://localhost:8080

# Vérifier la base de données
docker-compose exec db mysqladmin ping -h localhost -u root -p
```

**L'application devrait être accessible sur** : http://localhost:8080

## 🔧 Configuration Nginx (Reverse Proxy SSL)

### Installation rapide

```bash
# Créer le fichier de configuration
sudo nano /etc/nginx/sites-available/queridohijo.es
```

Coller cette configuration :

```nginx
server {
    listen 80;
    server_name queridohijo.es www.queridohijo.es;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name queridohijo.es www.queridohijo.es;

    ssl_certificate /etc/letsencrypt/live/queridohijo.es/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/queridohijo.es/privkey.pem;

    location / {
        proxy_pass http://localhost:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }

    client_max_body_size 20M;
}
```

Activer et obtenir le certificat SSL :

```bash
# Obtenir le certificat Let's Encrypt
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d queridohijo.es -d www.queridohijo.es

# Activer le site
sudo ln -s /etc/nginx/sites-available/queridohijo.es /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

## 📋 Commandes essentielles

### Gestion quotidienne

```bash
# Démarrer
docker-compose up -d

# Arrêter
docker-compose down

# Redémarrer
docker-compose restart

# Voir les logs en temps réel
docker-compose logs -f app

# Shell dans l'application
docker-compose exec app bash
```

### Base de données

```bash
# Exécuter les migrations
docker-compose exec app php bin/console doctrine:migrations:migrate

# Entrer dans MySQL
docker-compose exec db mysql -u queridohijo -p

# Backup de la DB
docker-compose exec db mysqldump -u queridohijo -p queridohijo > backup_$(date +%Y%m%d).sql

# Restaurer une DB
docker-compose exec -T db mysql -u queridohijo -p queridohijo < backup.sql
```

### Maintenance

```bash
# Vider le cache
docker-compose exec app php bin/console cache:clear

# Rebuild du CSS
docker-compose exec app npm run build:css

# Vérifier les permissions
docker-compose exec app chown -R www-data:www-data /var/www/html/var
```

## 🔄 Mise à jour de l'application

```bash
# 1. Arrêter
docker-compose down

# 2. Pull les changements
git pull origin master

# 3. Rebuild (si nécessaire)
docker-compose build --no-cache

# 4. Redémarrer
docker-compose up -d

# 5. Migrations
docker-compose exec app php bin/console doctrine:migrations:migrate --no-interaction

# 6. Cache
docker-compose exec app php bin/console cache:clear
```

## 🐛 Dépannage rapide

### L'app ne démarre pas

```bash
# Voir les logs
docker-compose logs app

# Vérifier les erreurs
docker-compose exec app tail -f /var/www/html/var/log/prod.log
```

### Erreur de base de données

```bash
# Vérifier que MySQL fonctionne
docker-compose ps db
docker-compose logs db

# Vérifier la connexion
docker-compose exec db mysql -u root -p
```

### Problème de permissions

```bash
docker-compose exec app chown -R www-data:www-data /var/www/html/var
docker-compose exec app chmod -R 775 /var/www/html/var
```

### Rebuild complet

```bash
# Cleanup total
docker-compose down -v
docker system prune -a

# Rebuild from scratch
docker-compose build --no-cache
docker-compose up -d
```

## 💾 Backup automatique

Créer `/opt/scripts/backup-queridohijo.sh` :

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
docker-compose -f /path/to/queridohijo/docker-compose.yml exec -T db \
  mysqldump -u queridohijo -p$MYSQL_PASSWORD queridohijo | \
  gzip > /var/backups/queridohijo/backup_${DATE}.sql.gz
```

Ajouter au cron :

```bash
chmod +x /opt/scripts/backup-queridohijo.sh

# Backup quotidien à 2h du matin
crontab -e
# Ajouter:
0 2 * * * /opt/scripts/backup-queridohijo.sh
```

## 📞 Aide

**Documentation complète** : `README.docker.md`

**Problèmes courants :**

| Problème | Solution |
|----------|----------|
| Container ne démarre pas | `docker-compose logs app` |
| Erreur "connection refused" | Vérifier `DATABASE_URL` utilise `queridohijo-db` |
| Page blanche | Vérifier permissions + cache |
| CSS manquant | `docker-compose exec app npm run build:css` |

**Support** : Consultez les logs et vérifiez `.env.local`

## ✅ Checklist de production

Avant de mettre en production :

- [ ] `.env.local` créé avec toutes les bonnes valeurs
- [ ] `APP_SECRET` généré aléatoirement (32 chars)
- [ ] `DATABASE_URL` utilise `queridohijo-db` comme host
- [ ] Mots de passe MySQL forts et synchronisés
- [ ] Clés API Brevo, Google, Stripe configurées
- [ ] Reverse proxy Nginx configuré et testé
- [ ] Certificat SSL Let's Encrypt obtenu
- [ ] Backups automatiques configurés
- [ ] Permissions `.env.local` : `chmod 600`
- [ ] Application testée via https://queridohijo.es

Votre application est prête ! 🚀
