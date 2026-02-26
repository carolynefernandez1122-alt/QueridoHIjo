#!/bin/bash
# Script de diagnostic CSS pour production

echo "========================================="
echo "🔍 Diagnostic CSS QueridoHijo"
echo "========================================="
echo ""

echo "1️⃣ Vérification de l'existence du fichier CSS..."
if docker compose exec -T app test -f /var/www/html/public/build/app.css; then
    echo "✅ Le fichier app.css existe"

    echo ""
    echo "2️⃣ Taille du fichier CSS..."
    docker compose exec -T app ls -lh /var/www/html/public/build/app.css

    echo ""
    echo "3️⃣ Permissions du fichier..."
    docker compose exec -T app stat /var/www/html/public/build/app.css | grep -E "(Access|Uid|Gid)"

    echo ""
    echo "4️⃣ Premières lignes du CSS (vérifier qu'il n'est pas vide)..."
    docker compose exec -T app head -20 /var/www/html/public/build/app.css
else
    echo "❌ Le fichier app.css N'EXISTE PAS !"
    echo ""
    echo "🔧 Solution: Rebuilder le CSS dans le container..."
    echo "   docker compose exec app npm run build:css"
fi

echo ""
echo "5️⃣ Vérification du répertoire public/build..."
docker compose exec -T app ls -la /var/www/html/public/build/

echo ""
echo "6️⃣ Test d'accès HTTP au fichier CSS..."
STATUS=$(docker compose exec -T app curl -s -o /dev/null -w "%{http_code}" http://localhost/build/app.css)
if [ "$STATUS" = "200" ]; then
    echo "✅ Le fichier CSS est accessible via HTTP (200 OK)"
else
    echo "❌ Le fichier CSS n'est PAS accessible via HTTP (Status: $STATUS)"
fi

echo ""
echo "========================================="
echo "✅ Diagnostic terminé"
echo "========================================="
