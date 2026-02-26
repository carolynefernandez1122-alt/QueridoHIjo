#!/bin/bash
set -e

# ============================================================================
# Script de rollback QueridoHijo
# ============================================================================
# Ce script DOIT être exécuté sur le SERVEUR HÔTE (pas dans un container)
#
# Usage: ./rollback.sh <git-tag-ou-commit>
# Exemple: ./rollback.sh v1.0.0
# ============================================================================

# Couleurs pour les messages
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

log_info() { echo -e "${BLUE}ℹ️  $1${NC}"; }
log_success() { echo -e "${GREEN}✅ $1${NC}"; }
log_warning() { echo -e "${YELLOW}⚠️  $1${NC}"; }
log_error() { echo -e "${RED}❌ $1${NC}"; }

usage() {
    echo "Usage: $0 <git-tag-ou-commit>"
    echo ""
    echo "Rollback l'application vers un tag ou commit précédent"
    echo ""
    echo "Exemples:"
    echo "  $0 v1.0.0"
    echo "  $0 HEAD~1"
    echo ""
    exit 1
}

if [ $# -eq 0 ]; then
    log_error "Aucun tag/commit fourni"
    usage
fi

TARGET=$1
CURRENT=$(git describe --tags --exact-match 2>/dev/null || git rev-parse --short HEAD)

log_warning "🔄 ROLLBACK de QueridoHijo"
echo "=================================================="
echo ""
log_info "Version actuelle: $CURRENT"
log_info "Rollback vers: $TARGET"
echo ""
read -p "Êtes-vous sûr de vouloir effectuer le rollback? [y/N] " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    log_info "Rollback annulé"
    exit 0
fi

# Vérifier que le target existe
if ! git rev-parse "$TARGET" >/dev/null 2>&1; then
    log_error "Le tag/commit '$TARGET' n'existe pas"
    exit 1
fi

# Arrêter les containers
log_info "🛑 Arrêt des containers..."
docker compose down

# Checkout
log_info "📥 Checkout de $TARGET..."
git fetch --tags
git checkout "$TARGET"

# Rebuild et restart
log_info "🔨 Rebuild de l'image..."
docker compose build

log_info "🚀 Démarrage des containers..."
docker compose up -d

# Attendre
log_info "⏳ Attente du démarrage..."
sleep 10

# Migrations
log_info "📦 Migrations..."
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction || log_warning "Migrations échouées"

# Cache
log_info "🔥 Cache..."
docker compose exec -T app php bin/console cache:clear

echo ""
log_success "✅ Rollback terminé vers $TARGET"
log_info "Vérifiez: http://localhost:8080"
echo ""

exit 0
