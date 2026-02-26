# Spécifications Module Blog QueridoHijo

## Vue d'ensemble
Module de blog automatisé avec génération de contenu par IA (OpenAI) et publication automatique sur le site web et Facebook pour améliorer le SEO et attirer des familles/cuidadors.

---

## 1. Architecture du Blog

### Type
- **Blog custom** construit manuellement (pas de bundle externe)
- Gestion CRUD complète depuis l'interface admin existante
- Contrôle total sur l'intégration IA et automatisations

---

## 2. Structure de l'Entité BlogPost

### Champs principaux
| Champ | Type | Description |
|-------|------|-------------|
| `id` | int | ID auto-incrémenté |
| `title` | string(255) | Titre de l'article |
| `slug` | string(255) unique | URL-friendly slug |
| `content` | text | Contenu complet de l'article (HTML/Markdown) |
| `excerpt` | text nullable | Résumé court pour listings |
| `imagePath` | string(255) nullable | Chemin de l'image principale |
| `imageAlt` | string(255) nullable | Texte alternatif pour l'image (SEO) |
| `category` | string(100) | Catégorie de l'article |
| `status` | string(20) | draft / published / rejected |
| `metaDescription` | string(255) nullable | Meta description SEO (150-160 caractères) |
| `metaKeywords` | json nullable | Array de mots-clés SEO |
| `author` | string(255) nullable | Nom de l'auteur |
| `createdAt` | datetime | Date de création |
| `publishedAt` | datetime nullable | Date de publication effective |
| `updatedAt` | datetime nullable | Date de dernière modification |
| `facebookPostContent` | text nullable | Contenu généré pour le post Facebook |
| `validationToken` | string(64) unique nullable | Token secret pour preview Telegram |
| `facebookPostId` | string(255) nullable | ID du post Facebook publié |
| `publishedOnFacebook` | boolean | Statut de publication Facebook |
| `views` | int | Nombre de vues de l'article |

---

## 3. Catégories

### Liste complète (8 catégories)
1. **Consejos para Familias** - Conseils pratiques pour les familles
2. **Consejos para Cuidadores** - Conseils métier pour les cuidadors
3. **Salud y Bienestar Senior** - Santé et bien-être des personnes âgées
4. **Testimonios** - Témoignages (géré manuellement uniquement)
5. **Legislación y Ayudas** - Droits, aides financières, aspects légaux
6. **Actividades y Estimulación** - Activités et stimulation cognitive
7. **Nutrición y Alimentación** - Alimentation adaptée aux seniors
8. **Noticias QueridoHijo** - Actualités de la plateforme

### Catégories actives pour l'IA (7)
Toutes sauf **Testimonios** (réservé aux vrais témoignages)

### Rotation
Distribution équilibrée automatique entre les 7 catégories actives

---

## 4. Génération du Contenu par IA

### Configuration OpenAI
- **Modèle texte** : `gpt-5-nano` (économique)
- **Modèle images** : `dall-e-3` (standard 1024x1024, $0.04/image)
- **Budget** : Limité via configuration OpenAI

### Comportement de l'IA

#### Longueur des articles
- **Adaptative** selon le sujet et la catégorie
- Pas de longueur fixe imposée
- L'IA détermine la longueur optimale

#### Ton
- **Adaptatif** selon le sujet et le contexte
- Exemples :
  - Professionnel et rassurant pour "Salud y Bienestar"
  - Proche et empathique pour "Consejos para Familias"
  - Éducatif et expert pour "Legislación y Ayudas"

#### Structure
- **Flexible** selon le sujet et la catégorie
- Liberté créative totale de l'IA
- Éléments recommandés mais pas obligatoires :
  - Introduction accrocheuse
  - Listes à puces ou paragraphes structurés
  - Appel à l'action final
  - Questions rhétoriques pour engagement

#### Branding
- Mention **subtile** de QueridoHijo quand pertinent
- Intégration naturelle de l'offre du site
- Pas de promotion agressive

#### Public cible
- **50% Famille** / **50% Cuidador**
- Distribution équilibrée

---

## 5. Génération des Images (DALL-E)

### Style visuel
- **Mix adaptatif selon la catégorie**
- Exemples :
  - Photos réalistes pour "Salud y Bienestar"
  - Illustrations modernes pour "Actividades y Estimulación"
  - Style professionnel pour "Legislación y Ayudas"

### Contenu des images
**Inclure :**
- Personnes âgées souriantes et actives
- Soignants en action bienveillante
- Scènes de vie quotidienne positives (repas, activités, jardinage)

**Éviter absolument :**
- Hôpitaux
- Médicaments
- Tristesse, solitude, maladie visible

### Cohérence visuelle
Prompt de base constant pour toutes les images :
```
warm colors, professional photography, natural lighting, positive atmosphere, Spanish cultural context
```

---

## 6. Planification et Automatisation

### Workflow quotidien

#### 22h00 - Génération
1. Commande Symfony : `app:blog:generate`
2. Sélection aléatoire d'une catégorie (parmi les 7 actives)
3. Génération contenu texte (gpt-5-nano)
4. Génération image (dall-e-3)
5. Génération post Facebook court
6. Création BlogPost avec status `draft` + token validation
7. Envoi notification Telegram avec preview

#### 22h00-10h00 - Validation
1. Admin reçoit message Telegram avec :
   - Aperçu de l'article (titre, catégorie, extrait)
   - Lien preview privé : `/blog/preview/{token}`
   - 2 boutons : ✅ **Publier** / ❌ **Rejeter**
2. Admin valide ou rejette

#### 10h00 - Publication
1. Commande Symfony : `app:blog:publish`
2. Si article validé (status `approved`) :
   - Change status → `published`
   - Set `publishedAt` → now
   - Publication sur Facebook via API
   - Mise à jour sitemap.xml
3. Si pas de réponse = pas de publication (sécurité)

### Configuration CRON
```bash
# Génération quotidienne à 22h00
0 22 * * * cd /path/to/project && php bin/console app:blog:generate

# Publication quotidienne à 10h00
0 10 * * * cd /path/to/project && php bin/console app:blog:publish
```

---

## 7. Validation via Telegram

### Configuration requise
- **Bot Telegram** : À créer via @BotFather
- **Chat ID admin** : ID du chat pour recevoir les notifications

### Message Telegram format
```
🤖 Nouvel article généré !

📝 Titre : {title}
📂 Catégorie : {category}
📅 Publication prévue : Demain 10h00

{excerpt}

🔗 Preview : https://queridohijo.es/blog/preview/{token}

👇 Valider la publication ?
```

### Boutons inline
- `✅ Publier` → Callback change status → `approved`
- `❌ Rejeter` → Callback change status → `rejected`

### Routes API
- `POST /api/blog/validate/{token}/approve`
- `POST /api/blog/validate/{token}/reject`

---

## 8. Publication Facebook

### Configuration Meta Developer
**À configurer :**
1. Créer une App sur https://developers.facebook.com
2. Activer l'API Graph
3. Obtenir un **Page Access Token** longue durée
4. Permissions requises : `pages_manage_posts`, `pages_read_engagement`

### Format du post Facebook
**Style** : Court et accrocheur
**Contenu** :
- 2-3 lignes d'accroche + emojis
- Lien vers l'article complet : `https://queridohijo.es/blog/{category}/{slug}`
- CTA subtil

**Exemple généré par l'IA :**
```
👴💙 ¿Cómo elegir el mejor cuidador para tu ser querido?

Te compartimos 5 consejos clave para tomar la mejor decisión 🏡✨

Lee el artículo completo 👉 https://queridohijo.es/blog/consejos-familias/como-elegir-cuidador-persona-mayor
```

### Timing
- Publication **simultanée** à 10h00 (même heure que le blog)
- Même image que l'article du blog

### API Facebook
- Endpoint : `POST /{page-id}/photos` (avec image + caption)
- Stockage du `post_id` retourné dans `facebookPostId`

---

## 9. Configuration des APIs

### Variables d'environnement (.env)
```bash
###> OpenAI API ###
OPENAI_API_KEY=sk-proj-xxx
OPENAI_MODEL_TEXT=gpt-5-nano
OPENAI_MODEL_IMAGE=dall-e-3
###< OpenAI API ###

###> Telegram Bot ###
TELEGRAM_BOT_TOKEN=xxx:xxx
TELEGRAM_ADMIN_CHAT_ID=123456789
###< Telegram Bot ###

###> Facebook API ###
FACEBOOK_PAGE_ID=xxx
FACEBOOK_ACCESS_TOKEN=xxx
###< Facebook API ###

###> Blog Configuration ###
BLOG_BASE_URL=https://queridohijo.es
BLOG_IMAGES_PATH=/public/uploads/blog/
###< Blog Configuration ###
```

### Stockage des images
- **Local** : `/public/uploads/blog/{year}/{month}/`
- Structure : `{timestamp}_{slug}.png`
- Exemple : `public/uploads/blog/2025/10/1729012345_como-elegir-cuidador.png`

---

## 10. SEO et Optimisations

### URLs des articles
**Format** : `/blog/{category-slug}/{article-slug}`

**Exemples :**
- `/blog/consejos-familias/como-elegir-cuidador-persona-mayor`
- `/blog/salud-bienestar/prevenir-caidas-personas-mayores`
- `/blog/nutricion-alimentacion/dieta-equilibrada-senior`

### Mapping catégories → slugs
```php
'Consejos para Familias' => 'consejos-familias'
'Consejos para Cuidadores' => 'consejos-cuidadores'
'Salud y Bienestar Senior' => 'salud-bienestar'
'Testimonios' => 'testimonios'
'Legislación y Ayudas' => 'legislacion-ayudas'
'Actividades y Estimulación' => 'actividades-estimulacion'
'Nutrición y Alimentación' => 'nutricion-alimentacion'
'Noticias QueridoHijo' => 'noticias'
```

### Meta tags SEO (générés par IA)
```html
<meta name="description" content="{metaDescription}">
<meta name="keywords" content="{metaKeywords[0]}, {metaKeywords[1]}, ...">
<link rel="canonical" href="https://queridohijo.es/blog/{category}/{slug}">
```

### Open Graph tags
```html
<meta property="og:title" content="{title}">
<meta property="og:description" content="{excerpt}">
<meta property="og:image" content="https://queridohijo.es{imagePath}">
<meta property="og:url" content="https://queridohijo.es/blog/{category}/{slug}">
<meta property="og:type" content="article">
<meta property="article:published_time" content="{publishedAt}">
<meta property="article:author" content="{author}">
```

### Twitter Card tags
```html
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{title}">
<meta name="twitter:description" content="{excerpt}">
<meta name="twitter:image" content="https://queridohijo.es{imagePath}">
```

### Sitemap.xml
- Mise à jour automatique à chaque publication
- Ajout de l'article avec :
  - URL complète
  - `lastmod` = `publishedAt`
  - `priority` = 0.7
  - `changefreq` = monthly

---

## 11. Interface Admin

### Routes admin
- `GET /admin/blog` - Liste des articles
- `GET /admin/blog/create` - Formulaire création
- `POST /admin/blog` - Création article
- `GET /admin/blog/{id}/edit` - Formulaire édition
- `PUT /admin/blog/{id}` - Mise à jour
- `DELETE /admin/blog/{id}` - Suppression
- `GET /admin/blog/{id}` - Détails article

### Fonctionnalités CRUD
**Liste :**
- Pagination (20 articles/page)
- Filtres : statut, catégorie, date
- Recherche par titre/contenu
- Actions : Voir, Éditer, Supprimer
- Badge de statut (draft/published/rejected)
- Badge Facebook (publié ou non)

**Formulaire création/édition :**
- Tous les champs éditables
- Éditeur WYSIWYG pour le contenu (optionnel)
- Upload d'image manuel
- Prévisualisation
- Validation côté serveur

---

## 12. Interface Publique

### Routes publiques
- `GET /blog` - Liste de tous les articles publiés
- `GET /blog/{category-slug}` - Articles d'une catégorie
- `GET /blog/{category-slug}/{article-slug}` - Détail d'un article
- `GET /blog/preview/{token}` - Preview privée (validation Telegram)

### Page liste
- Affichage par grille (3 colonnes desktop, 1 mobile)
- Carte article : image + titre + extrait + date + catégorie
- Pagination
- Filtres par catégorie (sidebar)
- Recherche

### Page détail article
- Titre + meta (auteur, date, catégorie)
- Image principale
- Contenu complet (HTML formaté)
- Compteur de vues
- Boutons partage social (Facebook, Twitter, WhatsApp)
- Articles similaires (même catégorie)

---

## 13. Documentation de Configuration

### 1. Créer un Bot Telegram

**Étapes :**
1. Ouvrir Telegram et chercher **@BotFather**
2. Envoyer `/newbot`
3. Choisir un nom : `QueridoHijo Blog Bot`
4. Choisir un username : `queridohijo_blog_bot`
5. Copier le **Bot Token** fourni
6. Ajouter dans `.env` : `TELEGRAM_BOT_TOKEN=xxx`

**Obtenir le Chat ID :**
1. Démarrer une conversation avec le bot
2. Envoyer un message au bot
3. Aller sur : `https://api.telegram.org/bot{BOT_TOKEN}/getUpdates`
4. Trouver `"chat":{"id":123456789}` dans la réponse
5. Ajouter dans `.env` : `TELEGRAM_ADMIN_CHAT_ID=123456789`

### 2. Configurer Meta Developer + Facebook API

**Étapes :**
1. Aller sur https://developers.facebook.com
2. Créer une App → Type : "Business"
3. Ajouter le produit "API Graph"
4. Dans "Outils" → "Graph API Explorer" :
   - Sélectionner ta Page Facebook
   - Demander les permissions : `pages_manage_posts`, `pages_read_engagement`
   - Générer un token d'accès
5. **Convertir en token longue durée** :
   ```bash
   curl -X GET "https://graph.facebook.com/v18.0/oauth/access_token?grant_type=fb_exchange_token&client_id={APP_ID}&client_secret={APP_SECRET}&fb_exchange_token={SHORT_TOKEN}"
   ```
6. Copier le `access_token` longue durée
7. Obtenir le Page ID :
   ```bash
   curl -X GET "https://graph.facebook.com/v18.0/me/accounts?access_token={USER_ACCESS_TOKEN}"
   ```
8. Ajouter dans `.env` :
   ```bash
   FACEBOOK_PAGE_ID=xxx
   FACEBOOK_ACCESS_TOKEN=xxx
   ```

### 3. Configurer les CRON

**Sur le serveur de production :**
```bash
# Éditer la crontab
crontab -e

# Ajouter ces lignes
# Génération article blog à 22h00 tous les jours
0 22 * * * cd /var/www/queridohijo && php bin/console app:blog:generate >> /var/log/cron-blog-generate.log 2>&1

# Publication article blog à 10h00 tous les jours
0 10 * * * cd /var/www/queridohijo && php bin/console app:blog:publish >> /var/log/cron-blog-publish.log 2>&1
```

**Logs :**
- Surveiller `/var/log/cron-blog-generate.log`
- Surveiller `/var/log/cron-blog-publish.log`

---

## 14. Coûts Estimés (OpenAI)

### Par article
- **Texte** (gpt-5-nano) : ~$0.05-0.10
- **Image** (dall-e-3) : $0.04
- **Total** : ~$0.10-0.15 par article

### Mensuel
- 30 articles/mois × $0.15 = **~$4.50/mois**

### Annuel
- 365 articles/an × $0.15 = **~$55/an**

(Budget très contrôlable via limites OpenAI)

---

## 15. Commandes Symfony

### Génération d'article
```bash
php bin/console app:blog:generate [--category=xxx] [--no-notification]
```

**Options :**
- `--category` : Forcer une catégorie spécifique
- `--no-notification` : Ne pas envoyer de notification Telegram

### Publication d'article
```bash
php bin/console app:blog:publish [--force-id=123]
```

**Options :**
- `--force-id` : Forcer la publication d'un article spécifique (bypass validation)

### Test génération manuelle
```bash
php bin/console app:blog:generate --no-notification
```

---

## 16. Sécurité

### Preview Token
- Token unique de 64 caractères (256 bits)
- Validité : illimitée jusqu'à publication/rejet
- Route : `/blog/preview/{token}`
- Accès sans authentification mais token secret

### Protection CSRF
- Tous les formulaires admin avec token CSRF
- Validation côté serveur

### Upload d'images
- Validation type MIME (image/png, image/jpeg uniquement)
- Taille max : 5MB
- Scan anti-malware (optionnel)

### Rate limiting
- API validation Telegram : 10 requêtes/minute max
- Prévention spam

---

## 17. Tests à Effectuer

### Checklist de validation
- [ ] Création manuelle d'article depuis admin
- [ ] Édition d'article existant
- [ ] Suppression d'article
- [ ] Génération automatique via commande
- [ ] Réception notification Telegram
- [ ] Preview article via lien token
- [ ] Validation (Publier) via Telegram
- [ ] Rejet via Telegram
- [ ] Publication automatique à 10h
- [ ] Publication Facebook effective
- [ ] Mise à jour sitemap.xml
- [ ] Affichage liste articles publics
- [ ] Affichage détail article
- [ ] Meta tags SEO présents
- [ ] Open Graph tags présents
- [ ] Compteur de vues fonctionnel

---

## 18. Évolutions Futures (Hors Scope Initial)

### V2 possible
- Système de commentaires
- Newsletter automatique avec derniers articles
- Partage LinkedIn automatique
- Analytics détaillés (temps de lecture, taux de rebond)
- A/B testing sur titres
- Génération multi-langues (Catalan, Anglais)
- Intégration Instagram (carousel d'images)
- Publication Pinterest
- Génération de vidéos courtes (TikTok/Reels)

---

## 19. Responsabilités Techniques

### Services à créer
1. **OpenAIService** - Génération texte + images
2. **TelegramService** - Notifications + validation
3. **FacebookService** - Publication posts
4. **BlogService** - Logique métier blog
5. **SitemapService** - Génération sitemap dynamique

### Commandes Symfony
1. **GenerateBlogPostCommand** - Génération quotidienne (22h)
2. **PublishBlogPostCommand** - Publication quotidienne (10h)

### Contrôleurs
1. **AdminBlogController** - CRUD admin
2. **BlogController** - Routes publiques
3. **BlogApiController** - API validation Telegram

### Repositories
1. **BlogPostRepository** - Requêtes personnalisées

---

## 20. Contact & Support

**Développeur** : Claude Code
**Date de specs** : Octobre 2025
**Version** : 1.0

Pour toute question ou modification des specs, se référer à ce document.
