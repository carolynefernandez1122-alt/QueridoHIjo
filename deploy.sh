#!/bin/bash
set -e  # Arrêter en cas d'erreur

# ============================================================================
# Script de déploiement QueridoHijo
# ============================================================================
# Ce script DOIT être exécuté sur le SERVEUR HÔTE (pas dans un container)
#
# Usage: ./deploy.sh <git-tag>
# Exemple: ./deploy.sh v1.0.0
#
# Le script orchestre Docker depuis l'extérieur et exécute les commandes
# nécessaires à l'intérieur des containers via 'docker compose exec'
# ============================================================================

# Couleurs pour les messages
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction pour afficher les messages
log_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

log_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

log_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

log_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Fonction pour afficher l'usage
usage() {
    echo "Usage: $0 <git-tag>"
    echo ""
    echo "Déploie l'application sur un tag git spécifique"
    echo ""
    echo "Exemples:"
    echo "  $0 v1.0.0"
    echo "  $0 1.2.3"
    echo ""
    exit 1
}

# Vérifier qu'un argument est fourni
if [ $# -eq 0 ]; then
    log_error "Aucun tag git fourni"
    usage
fi

TAG=$1
PROJECT_DIR=$(pwd)
BACKUP_DIR="$PROJECT_DIR/backups"
BACKUP_DATE=$(date +%Y%m%d_%H%M%S)

log_info "🚀 Déploiement de QueridoHijo sur le tag: $TAG"
echo "=================================================="
echo ""

# Vérifier qu'on est bien dans un repo git
if [ ! -d .git ]; then
    log_error "Ce script doit être exécuté depuis la racine du projet git"
    exit 1
fi

# Sauvegarder le tag actuel pour rollback
CURRENT_TAG=$(git describe --tags --exact-match 2>/dev/null || git rev-parse --short HEAD)
log_info "Version actuelle: $CURRENT_TAG"

# Vérifier que docker-compose.yml existe
if [ ! -f docker-compose.yml ]; then
    log_error "docker-compose.yml introuvable"
    exit 1
fi

# Vérifier que .env.local existe
if [ ! -f .env.local ]; then
    log_error ".env.local introuvable - créez-le avec: cp .env.example .env.local"
    exit 1
fi

# Créer le répertoire de backup si nécessaire
mkdir -p "$BACKUP_DIR"

# 1. Backup de la base de données
log_info "📦 Backup de la base de données..."
if docker compose ps db | grep -q "Up"; then
    MYSQL_PASSWORD=$(grep "^MYSQL_PASSWORD=" .env.local | cut -d '=' -f2)
    docker compose exec -T db mysqldump -u queridohijo -p"$MYSQL_PASSWORD" queridohijo 2>/dev/null | \
        gzip > "$BACKUP_DIR/db_backup_${BACKUP_DATE}_before_${TAG}.sql.gz"

    if [ -f "$BACKUP_DIR/db_backup_${BACKUP_DATE}_before_${TAG}.sql.gz" ]; then
        log_success "Backup DB créé: $BACKUP_DIR/db_backup_${BACKUP_DATE}_before_${TAG}.sql.gz"
    else
        log_warning "Impossible de créer le backup DB (peut-être que les containers ne sont pas démarrés)"
    fi
else
    log_warning "Container DB non démarré - backup DB ignoré"
fi

# 2. Fetch les tags depuis le remote
log_info "🔄 Récupération des tags depuis le remote..."
git fetch --tags
log_success "Tags récupérés"

# 3. Vérifier que le tag existe
if ! git rev-parse "$TAG" >/dev/null 2>&1; then
    log_error "Le tag '$TAG' n'existe pas"
    log_info "Tags disponibles:"
    git tag -l
    exit 1
fi

# 4. Stash les changements locaux éventuels
log_info "💾 Sauvegarde des changements locaux..."
git stash push -u -m "Auto-stash before deploy to $TAG"

# 5. Checkout le tag
log_info "📥 Checkout du tag $TAG..."
if git checkout "$TAG"; then
    log_success "Checkout effectué sur $TAG"
else
    log_error "Échec du checkout"
    log_info "Rollback au tag précédent..."
    git checkout "$CURRENT_TAG"
    docker compose up -d
    exit 1
fi

# 6. Vérifier les fichiers critiques
log_info "🔍 Vérification des fichiers critiques..."
MISSING_FILES=()

if [ ! -f "Dockerfile" ]; then MISSING_FILES+=("Dockerfile"); fi
if [ ! -f "docker-compose.yml" ]; then MISSING_FILES+=("docker-compose.yml"); fi
if [ ! -f "composer.json" ]; then MISSING_FILES+=("composer.json"); fi
if [ ! -f "package.json" ]; then MISSING_FILES+=("package.json"); fi

if [ ${#MISSING_FILES[@]} -ne 0 ]; then
    log_error "Fichiers manquants: ${MISSING_FILES[*]}"
    log_info "Rollback..."
    git checkout "$CURRENT_TAG"
    docker compose up -d
    exit 1
fi

log_success "Tous les fichiers critiques sont présents"

# 7. Build l'image Docker (AVANT d'arrêter pour minimiser le downtime)
log_info "🔨 Build de la nouvelle image Docker..."
log_warning "⚡ L'application reste en ligne pendant le build"
if docker compose build; then
    log_success "Image Docker buildée avec succès"
else
    log_error "Échec du build Docker"
    log_info "Rollback au tag précédent..."
    git checkout "$CURRENT_TAG"
    docker compose build
    docker compose up -d
    exit 1
fi

# 8. Arrêter les containers (downtime minimal)
log_info "🛑 Arrêt rapide des containers pour basculer sur la nouvelle image..."
docker compose down
log_success "Containers arrêtés"

# 9. Démarrer les containers avec la nouvelle image
log_info "🚀 Démarrage des containers..."
if docker compose up -d; then
    log_success "Containers démarrés"
else
    log_error "Échec du démarrage des containers"
    log_info "Rollback..."
    git checkout "$CURRENT_TAG"
    docker compose build
    docker compose up -d
    exit 1
fi

# 10. Attendre que les services soient prêts
log_info "⏳ Attente du démarrage complet des services..."
sleep 10

# Vérifier que l'app est accessible
RETRY_COUNT=0
MAX_RETRIES=30
while ! docker compose exec -T app curl -f http://localhost/ > /dev/null 2>&1; do
    RETRY_COUNT=$((RETRY_COUNT + 1))
    if [ $RETRY_COUNT -ge $MAX_RETRIES ]; then
        log_error "L'application ne répond pas après $MAX_RETRIES tentatives"
        log_info "Consultez les logs: docker compose logs -f app"
        exit 1
    fi
    echo -n "."
    sleep 2
done
echo ""
log_success "Application démarrée et accessible"

# 11. Exécuter les migrations
log_info "📦 Exécution des migrations de base de données..."
if docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction; then
    log_success "Migrations exécutées avec succès"
else
    log_warning "Certaines migrations ont échoué - vérifiez les logs"
fi

# 12. Vider le cache
log_info "🔥 Vidage du cache Symfony..."
docker compose exec -T app php bin/console cache:clear
log_success "Cache vidé"

# 13. Vérifier les permissions
log_info "🔒 Vérification des permissions..."
docker compose exec -T app chown -R www-data:www-data /var/www/html/var
docker compose exec -T app chmod -R 775 /var/www/html/var

# Fixer les permissions des uploads (pour éviter les conflits avec git)
log_info "📁 Configuration des permissions uploads..."
docker compose exec -T app mkdir -p /var/www/html/public/uploads/profile_pictures
docker compose exec -T app mkdir -p /var/www/html/public/uploads/certifications
docker compose exec -T app mkdir -p /var/www/html/public/uploads/verification
docker compose exec -T app mkdir -p /var/www/html/public/uploads/blog
docker compose exec -T app chown -R www-data:www-data /var/www/html/public/uploads
docker compose exec -T app chmod -R 775 /var/www/html/public/uploads
log_success "Permissions correctes"

# 14. Configuration des CRON jobs pour le module blog
log_info "⏰ Configuration des CRON jobs pour le module blog..."

# Créer le fichier crontab pour le blog
cat > /tmp/queridohijo_crontab << 'CRONEOF'
# Module Blog QueridoHijo
# Génération automatique d'articles à 22h chaque jour
0 22 * * * cd /var/www/html && php bin/console app:blog:generate >> /var/www/html/var/log/blog_generate.log 2>&1

# Publication automatique d'articles approuvés à 10h chaque jour
0 10 * * * cd /var/www/html && php bin/console app:blog:publish >> /var/www/html/var/log/blog_publish.log 2>&1

CRONEOF

# Copier le fichier crontab dans le container
docker cp /tmp/queridohijo_crontab "$(docker compose ps -q app):/tmp/queridohijo_crontab" 2>/dev/null || true

# Installer le crontab dans le container
if docker compose exec -T app bash -c "command -v crontab > /dev/null 2>&1"; then
    docker compose exec -T app crontab /tmp/queridohijo_crontab
    docker compose exec -T app service cron restart 2>/dev/null || true
    log_success "CRON jobs configurés (génération 22h, publication 10h)"

    # Afficher les cron jobs installés pour vérification
    log_info "CRON jobs actifs:"
    docker compose exec -T app crontab -l | grep -v "^#" | grep -v "^$" || true
else
    log_warning "CRON non disponible dans le container - configuration manuelle requise"
    log_info "Ajoutez manuellement sur le serveur hôte:"
    echo "  0 22 * * * docker compose -f $(pwd)/docker-compose.yml exec -T app php bin/console app:blog:generate"
    echo "  0 10 * * * docker compose -f $(pwd)/docker-compose.yml exec -T app php bin/console app:blog:publish"
fi

# Nettoyer le fichier temporaire
rm -f /tmp/queridohijo_crontab

# Note: Les fichiers de log du blog sont créés automatiquement par le docker-entrypoint.sh
log_success "Configuration du module blog terminée"

# 15. Healthcheck final
log_info "🏥 Healthcheck final..."
echo ""

# Vérifier l'app
if curl -f http://localhost:8080 > /dev/null 2>&1; then
    log_success "✅ Application: OK"
else
    log_warning "⚠️  Application: Potentiel problème (vérifiez http://localhost:8080)"
fi

# Vérifier la DB
if docker compose exec -T db mysqladmin ping -h localhost -u root -p"$(grep MYSQL_ROOT_PASSWORD .env.local | cut -d= -f2)" > /dev/null 2>&1; then
    log_success "✅ Base de données: OK"
else
    log_warning "⚠️  Base de données: Potentiel problème"
fi

# Status des containers
echo ""
log_info "📊 Status des containers:"
docker compose ps

# 16. Résumé du déploiement
echo ""
echo "=================================================="
log_success "🎉 Déploiement terminé avec succès!"
echo "=================================================="
echo ""
log_info "Version déployée: $TAG"
log_info "Version précédente: $CURRENT_TAG"
log_info "Backup DB: $BACKUP_DIR/db_backup_${BACKUP_DATE}_before_${TAG}.sql.gz"
echo ""
log_info "📝 Prochaines étapes:"
echo "  - Vérifier l'application: http://localhost:8080"
echo "  - Consulter les logs: docker compose logs -f app"
echo "  - Consulter les logs DB: docker compose logs -f db"
echo ""
log_info "🔄 En cas de problème, rollback manuel:"
echo "  git checkout $CURRENT_TAG"
echo "  docker compose build && docker compose up -d"
echo ""
log_info "💾 Pour restaurer la DB:"
echo "  gunzip < $BACKUP_DIR/db_backup_${BACKUP_DATE}_before_${TAG}.sql.gz | docker compose exec -T db mysql -u queridohijo -p queridohijo"
echo ""

# Garder uniquement les 10 derniers backups
log_info "🧹 Nettoyage des anciens backups..."
cd "$BACKUP_DIR"
ls -t db_backup_*.sql.gz 2>/dev/null | tail -n +11 | xargs rm -f 2>/dev/null || true
BACKUP_COUNT=$(ls -1 db_backup_*.sql.gz 2>/dev/null | wc -l)
log_success "Backups conservés: $BACKUP_COUNT (max 10)"

exit 0
