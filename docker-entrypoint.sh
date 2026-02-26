#!/bin/bash
set -e

echo "🚀 QueridoHijo - Starting application..."

# Attendre que la base de données soit prête
echo "⏳ Waiting for database to be ready..."
until php bin/console doctrine:query:sql "SELECT 1" > /dev/null 2>&1; do
    echo "   Database is unavailable - sleeping"
    sleep 2
done
echo "✅ Database is ready!"

# Vérifier les permissions
echo "🔒 Setting up permissions..."
chown -R www-data:www-data /var/www/html/var
chown -R www-data:www-data /var/www/html/public/uploads
chown -R www-data:www-data /var/www/html/public/certifications
chown -R www-data:www-data /var/www/html/public/identity_documents
chmod -R 775 /var/www/html/var

# Exécuter les migrations
echo "📦 Running database migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration || true

# Vider et réchauffer le cache EN TANT QUE www-data (CRUCIAL pour les permissions)
echo "🔥 Warming up cache (as www-data)..."
su -s /bin/sh www-data -c "php bin/console cache:clear --no-warmup --env=prod"
su -s /bin/sh www-data -c "php bin/console cache:warmup --env=prod"

# Vérifier les assets
if [ ! -f "public/build/app.css" ]; then
    echo "⚠️  CSS build file not found, running build..."
    npm run build:css
fi

# Configurer et démarrer le service cron
echo "⏰ Setting up cron jobs..."

# S'assurer que les fichiers de log existent (normalement créés dans Dockerfile)
mkdir -p /var/www/html/var/log
touch /var/www/html/var/log/blog_generate.log
touch /var/www/html/var/log/blog_publish.log
chown www-data:www-data /var/www/html/var/log/blog_generate.log /var/www/html/var/log/blog_publish.log

# Installer le crontab pour www-data (pas pour root)
if [ -f /tmp/queridohijo_crontab ]; then
    # Copier le crontab pour l'utilisateur www-data
    crontab -u www-data /tmp/queridohijo_crontab
    echo "✅ Cron jobs installed for www-data"

    # Afficher les cron jobs pour vérification
    echo "📋 Active cron jobs:"
    crontab -u www-data -l | grep -v "^#" | grep -v "^$" || echo "   (none)"
else
    echo "⚠️  No crontab file found at /tmp/queridohijo_crontab"
fi

# Démarrer le daemon cron en arrière-plan
if command -v cron > /dev/null 2>&1; then
    # Démarrer cron en mode daemon (background)
    cron
    echo "✅ Cron daemon started"
else
    echo "⚠️  Cron command not available in container"
fi

echo "✅ Application is ready!"
echo "📍 Listening on port 80"

# Exécuter la commande passée au conteneur (apache2-foreground)
exec "$@"
