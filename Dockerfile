# Dockerfile pour QueridoHijo - Production avec Apache + PHP 8.3
FROM php:8.3-apache

# Arguments de build
ARG DEBIAN_FRONTEND=noninteractive

# Métadonnées
LABEL maintainer="QueridoHijo"
LABEL version="1.0"

# Installation des dépendances système
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    curl \
    nodejs \
    npm \
    cron \
    && rm -rf /var/lib/apt/lists/*

# Installation des extensions PHP requises par Symfony
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    intl \
    pdo \
    pdo_mysql \
    zip \
    gd \
    opcache \
    mbstring \
    xml

# Configuration d'Apache
RUN a2enmod rewrite headers expires deflate ssl

# Configuration PHP pour production
RUN { \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.revalidate_freq=2'; \
    echo 'opcache.fast_shutdown=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'opcache.enable=1'; \
    echo 'realpath_cache_size=4096K'; \
    echo 'realpath_cache_ttl=600'; \
    echo 'memory_limit=256M'; \
    echo 'upload_max_filesize=20M'; \
    echo 'post_max_size=20M'; \
    echo 'max_execution_time=30'; \
    echo 'date.timezone=Europe/Madrid'; \
} > /usr/local/etc/php/conf.d/php-production.ini

# Installation de Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configuration du document root Apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Configuration Apache VirtualHost pour Symfony
RUN echo '<VirtualHost *:80>\n\
    ServerAdmin admin@queridohijo.com\n\
    DocumentRoot /var/www/html/public\n\
    \n\
    <Directory /var/www/html/public>\n\
        AllowOverride None\n\
        Require all granted\n\
        FallbackResource /index.php\n\
    </Directory>\n\
    \n\
    <Directory /var/www/html/public/bundles>\n\
        FallbackResource disabled\n\
    </Directory>\n\
    \n\
    # Cache HTTP agressif pour assets statiques (images, CSS, JS)\n\
    # Les fichiers avec hash changent de nom à chaque modif => cache 1 an safe\n\
    <FilesMatch "\\.(ico|jpg|jpeg|png|gif|webp|svg|css|js|woff|woff2|ttf|eot)$">\n\
        # Cache 1 an (31536000 secondes)\n\
        Header set Cache-Control "public, max-age=31536000, immutable"\n\
        # Désactiver ETag (redondant avec Cache-Control)\n\
        Header unset ETag\n\
        FileETag None\n\
    </FilesMatch>\n\
    \n\
    # Pas de cache pour les fichiers PHP/HTML dynamiques\n\
    <FilesMatch "\\.(php|html)$">\n\
        Header set Cache-Control "no-cache, no-store, must-revalidate"\n\
        Header set Pragma "no-cache"\n\
        Header set Expires 0\n\
    </FilesMatch>\n\
    \n\
    # Compression gzip pour texte/CSS/JS\n\
    <IfModule mod_deflate.c>\n\
        AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript\n\
        AddOutputFilterByType DEFLATE application/javascript application/json application/xml\n\
    </IfModule>\n\
    \n\
    ErrorLog ${APACHE_LOG_DIR}/error.log\n\
    CustomLog ${APACHE_LOG_DIR}/access.log combined\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de dépendances en premier (cache Docker)
COPY composer.json composer.lock symfony.lock ./
COPY package.json ./

# Installer les dépendances PHP (sans scripts pour éviter les erreurs)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --optimize-autoloader

# Copier tous les fichiers du projet
COPY . .

# Finaliser l'installation Composer avec autoloader optimisé
RUN composer dump-autoload --optimize --classmap-authoritative --no-dev

# Installer les assets JavaScript de l'importmap (Alpine.js, Stimulus, etc.)
# Doit être APRÈS dump-autoload pour que Symfony puisse démarrer
# Utiliser APP_ENV=prod pour éviter de charger les bundles de dev
RUN APP_ENV=prod php bin/console importmap:install

# Compiler les assets AssetMapper pour la production (CRUCIAL)
# Copie les fichiers de assets/vendor/ vers public/assets/
RUN APP_ENV=prod php bin/console asset-map:compile

# Créer les répertoires nécessaires AVANT le build
RUN mkdir -p var/cache var/log public/build public/uploads public/certifications public/identity_documents

# Installer TOUTES les dépendances npm (y compris devDependencies pour Tailwind)
RUN npm install

# Build des assets (Tailwind CSS) - crée public/build/app.css
RUN npm run build:css

# Vérifier que le CSS a bien été créé
RUN test -f public/build/app.css || (echo "ERROR: public/build/app.css not created!" && exit 1)

# Nettoyer les node_modules de dev après le build pour réduire la taille
RUN npm prune --production

# Créer les fichiers de log pour le blog (évite erreur chown au démarrage)
RUN touch var/log/blog_generate.log var/log/blog_publish.log

# Configurer les permissions (www-data doit pouvoir lire/écrire)
RUN chown -R www-data:www-data var public/uploads public/certifications public/identity_documents public/build var/log \
    && chmod -R 775 var public/uploads public/certifications public/identity_documents \
    && chmod -R 755 public/build

# IMPORTANT: Vider le cache créé pendant le build (appartient à root)
# Le cache sera recréé au premier démarrage par www-data avec les bonnes permissions
RUN rm -rf var/cache/prod/* var/cache/dev/* 2>/dev/null || true

# Script d'entrypoint pour les migrations et warmup du cache
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Exposer le port 80
EXPOSE 80

# Utiliser l'entrypoint personnalisé
ENTRYPOINT ["docker-entrypoint.sh"]

# Démarrer Apache en mode foreground
CMD ["apache2-foreground"]
