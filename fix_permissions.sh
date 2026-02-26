#!/bin/bash
set -e

# ============================================================================
# Script de correction des permissions - Container App
# ============================================================================
# Corrige automatiquement les permissions dans le container Symfony/Apache
# Usage: ./fix_permissions.sh
# ============================================================================

# Couleurs
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

log_info() { echo -e "${BLUE}ℹ️  $1${NC}"; }
log_success() { echo -e "${GREEN}✅ $1${NC}"; }
log_warning() { echo -e "${YELLOW}⚠️  $1${NC}"; }
log_error() { echo -e "${RED}❌ $1${NC}"; }

# Fonction pour exécuter une commande dans le container (auto-détection)
docker_exec() {
    if command -v docker compose &> /dev/null && docker compose ps app &> /dev/null; then
        # docker compose est disponible
        docker compose exec "$@"
    elif docker ps --filter "name=queridohijo-app" --format "{{.Names}}" | grep -q "queridohijo-app"; then
        # Utiliser docker exec avec le nom du container
        local service=$1
        shift
        docker exec queridohijo-app "$@"
    else
        log_error "Impossible de trouver le container app"
        exit 1
    fi
}

echo "=================================================="
log_info "🔧 Correction des permissions - Container App"
echo "=================================================="
echo ""

# Vérifier que le container app tourne
if docker ps --filter "name=queridohijo-app" --filter "status=running" --format "{{.Names}}" | grep -q "queridohijo-app"; then
    log_success "Container queridohijo-app trouvé"
elif docker compose ps app 2>/dev/null | grep -q "Up"; then
    log_success "Container app trouvé"
else
    log_error "Le container 'app' ne tourne pas"
    log_info "Démarrez-le avec: docker compose up -d"
    exit 1
fi

# Demander confirmation
log_warning "Ce script va corriger les permissions dans le container app"
echo ""
read -p "Continuer? [y/N] " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    log_info "Opération annulée"
    exit 0
fi

echo ""

# 1. Créer les répertoires manquants
log_info "📁 Création des répertoires manquants..."

DIRS=(
    "/var/www/html/var"
    "/var/www/html/var/cache"
    "/var/www/html/var/log"
    "/var/www/html/public/uploads"
    "/var/www/html/public/certifications"
    "/var/www/html/public/identity_documents"
)

for DIR in "${DIRS[@]}"; do
    if ! docker_exec -T app test -d "$DIR" 2>/dev/null; then
        log_info "Création de $DIR"
        docker_exec -T app mkdir -p "$DIR"
    fi
done

log_success "Répertoires créés"
echo ""

# 2. Fixer les permissions dans le container
log_info "🔒 Correction des permissions dans le container..."

# Changer le propriétaire pour www-data
docker_exec -T app chown -R www-data:www-data /var/www/html/var
docker_exec -T app chown -R www-data:www-data /var/www/html/public/uploads
docker_exec -T app chown -R www-data:www-data /var/www/html/public/certifications
docker_exec -T app chown -R www-data:www-data /var/www/html/public/identity_documents

log_success "Propriétaire changé à www-data:www-data"

# Définir les permissions correctes
docker_exec -T app chmod -R 775 /var/www/html/var
docker_exec -T app chmod -R 775 /var/www/html/public/uploads
docker_exec -T app chmod -R 775 /var/www/html/public/certifications
docker_exec -T app chmod -R 775 /var/www/html/public/identity_documents

log_success "Permissions définies à 775"
echo ""

# 3. Vider le cache Symfony proprement
log_info "🔥 Vidage du cache Symfony..."

if docker_exec -T app php bin/console cache:clear --no-warmup 2>/dev/null; then
    log_success "Cache vidé"
else
    log_warning "Impossible de vider le cache - tentative manuelle..."
    docker_exec -T app rm -rf /var/www/html/var/cache/*
    log_success "Cache supprimé manuellement"
fi

# Warmup du cache
log_info "♨️  Warmup du cache..."
docker_exec -T app php bin/console cache:warmup 2>/dev/null || log_warning "Warmup échoué (non critique)"

echo ""

# 4. Vérifier les permissions sur l'hôte (pour les volumes montés)
log_info "💾 Ajustement des permissions sur l'hôte..."

# Obtenir l'UID du user actuel
HOST_USER=$(whoami)
log_info "Utilisateur hôte: $HOST_USER"

# Créer les répertoires sur l'hôte si nécessaire
mkdir -p ./public/uploads
mkdir -p ./public/certifications
mkdir -p ./public/identity_documents
mkdir -p ./var/log

# Fonction pour changer les permissions avec ou sans sudo
fix_host_perms() {
    local dir=$1
    local perms=$2

    # Tester si on peut écrire dans le répertoire
    if [ -w "$dir" ]; then
        chmod -R "$perms" "$dir" 2>/dev/null || log_warning "Impossible de changer les permissions de $dir"
    else
        # Le répertoire n'est pas writable, essayer avec sudo
        if command -v sudo &> /dev/null; then
            log_warning "$dir appartient à un autre utilisateur, utilisation de sudo..."
            sudo chown -R "$HOST_USER:$HOST_USER" "$dir" 2>/dev/null || log_warning "sudo chown échoué pour $dir"
            sudo chmod -R "$perms" "$dir" 2>/dev/null || log_warning "sudo chmod échoué pour $dir"
        else
            log_warning "⚠️  Permissions de $dir non modifiables (pas de sudo disponible)"
            log_info "   → Exécutez manuellement: sudo chown -R $HOST_USER:$HOST_USER $dir && sudo chmod -R $perms $dir"
        fi
    fi
}

# Option: Rendre les fichiers accessibles depuis l'hôte et le container
if [ "$1" == "--dev" ]; then
    log_warning "Mode DEV: Permissions 777 (à utiliser uniquement en développement)"
    TARGET_PERMS=777
else
    log_info "Mode PROD: Permissions 775"
    TARGET_PERMS=775
fi

# Appliquer les permissions
fix_host_perms "./public/uploads" "$TARGET_PERMS"
fix_host_perms "./public/certifications" "$TARGET_PERMS"
fix_host_perms "./public/identity_documents" "$TARGET_PERMS"
fix_host_perms "./var" "$TARGET_PERMS"

log_success "Permissions hôte ajustées"
echo ""

# 5. Test d'écriture
log_info "✍️  Test d'écriture..."

TEST_FILE="/var/www/html/var/test_permissions_fixed.tmp"
if docker_exec -T app bash -c "echo 'permissions OK' > $TEST_FILE"; then
    CONTENT=$(docker_exec -T app cat "$TEST_FILE")
    docker_exec -T app rm -f "$TEST_FILE"
    log_success "Test d'écriture réussi: $CONTENT"
else
    log_error "Test d'écriture ÉCHOUÉ"
    exit 1
fi

echo ""

# 6. Résumé
echo "=================================================="
log_success "✅ Permissions corrigées avec succès!"
echo "=================================================="
echo ""

log_info "📋 Vérification finale des permissions:"
docker_exec -T app stat -c "%a %U:%G %n" \
    /var/www/html/var \
    /var/www/html/public/uploads \
    /var/www/html/public/certifications \
    /var/www/html/public/identity_documents

echo ""
log_info "🔄 Actions recommandées:"
echo "  1. Redémarrer l'application: docker compose restart app"
echo "  2. Vérifier les logs: docker compose logs -f app"
echo "  3. Tester l'accès: curl http://localhost:8080"
echo ""

log_info "💡 Pour un diagnostic complet:"
echo "  ./check_permissions.sh"
echo ""

exit 0
