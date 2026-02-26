#!/bin/bash
set -e

# ============================================================================
# Script de diagnostic des permissions - Container App
# ============================================================================
# Vérifie les permissions critiques dans le container Symfony/Apache
# Usage: ./check_permissions.sh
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
log_info "🔍 Diagnostic des permissions - Container App"
echo "=================================================="
echo ""

# Vérifier que le container app tourne
if docker ps --filter "name=queridohijo-app" --filter "status=running" --format "{{.Names}}" | grep -q "queridohijo-app"; then
    log_success "Container queridohijo-app est démarré"
elif docker compose ps app 2>/dev/null | grep -q "Up"; then
    log_success "Container app est démarré"
else
    log_error "Le container 'app' ne tourne pas"
    log_info "Démarrez-le avec: docker compose up -d"
    exit 1
fi
echo ""

# 1. Vérifier l'utilisateur dans le container
log_info "📋 Utilisateur Apache dans le container:"
docker_exec app ps aux | head -3
echo ""

# 2. Vérifier les permissions des répertoires critiques
log_info "📁 Permissions des répertoires critiques:"
echo ""

DIRS=(
    "/var/www/html/var"
    "/var/www/html/var/cache"
    "/var/www/html/var/log"
    "/var/www/html/public/uploads"
    "/var/www/html/public/certifications"
    "/var/www/html/public/identity_documents"
)

ISSUES_FOUND=0

for DIR in "${DIRS[@]}"; do
    echo -n "Checking $DIR ... "

    # Vérifier si le répertoire existe
    if ! docker_exec -T app test -d "$DIR" 2>/dev/null; then
        log_warning "N'EXISTE PAS"
        ISSUES_FOUND=$((ISSUES_FOUND + 1))
        continue
    fi

    # Obtenir les permissions
    PERMS=$(docker_exec -T app stat -c "%a %U:%G" "$DIR" 2>/dev/null)
    OWNER=$(echo "$PERMS" | awk '{print $2}')
    MODE=$(echo "$PERMS" | awk '{print $1}')

    # Vérifier si writable par www-data
    if docker_exec -T app test -w "$DIR" 2>/dev/null; then
        log_success "OK ($MODE $OWNER)"
    else
        log_error "NON WRITABLE ($MODE $OWNER)"
        ISSUES_FOUND=$((ISSUES_FOUND + 1))
    fi
done

echo ""

# 3. Test d'écriture réel
log_info "✍️  Test d'écriture dans var/:"
TEST_FILE="/var/www/html/var/test_write_permissions.tmp"

if docker_exec -T app bash -c "echo 'test' > $TEST_FILE 2>/dev/null"; then
    log_success "Écriture OK dans var/"
    docker_exec -T app rm -f "$TEST_FILE" 2>/dev/null
else
    log_error "Impossible d'écrire dans var/"
    ISSUES_FOUND=$((ISSUES_FOUND + 1))
fi

echo ""

# 4. Vérifier les permissions sur l'hôte (volumes montés)
log_info "💾 Permissions sur l'hôte (volumes montés):"
echo ""

HOST_DIRS=(
    "./public/uploads"
    "./public/certifications"
    "./public/identity_documents"
    "./var/log"
)

for DIR in "${HOST_DIRS[@]}"; do
    if [ -d "$DIR" ]; then
        PERMS=$(stat -f "%Sp %Su:%Sg" "$DIR" 2>/dev/null || stat -c "%A %U:%G" "$DIR" 2>/dev/null)
        echo "$DIR: $PERMS"
    else
        log_warning "$DIR: N'EXISTE PAS"
    fi
done

echo ""

# 5. Résumé
echo "=================================================="
if [ $ISSUES_FOUND -eq 0 ]; then
    log_success "✅ Aucun problème de permissions détecté"
else
    log_error "❌ $ISSUES_FOUND problème(s) détecté(s)"
    echo ""
    log_info "Pour corriger automatiquement:"
    echo "  ./fix_permissions.sh"
fi
echo "=================================================="
echo ""

# 6. Afficher les logs d'erreur récents
log_info "📋 Dernières erreurs dans les logs Symfony:"
docker_exec -T app bash -c "if [ -f /var/www/html/var/log/prod.log ]; then tail -20 /var/www/html/var/log/prod.log | grep -i 'error\|permission\|denied' || echo 'Aucune erreur récente'; else echo 'Fichier de log inexistant'; fi"

exit $ISSUES_FOUND
