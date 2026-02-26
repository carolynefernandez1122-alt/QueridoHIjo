# QueridoHijo - Ayuda para personas mayores

## Objectif Global
Créer une plateforme web permettant aux familles de trouver des soignants de confiance pour leurs proches âgés, en offrant sérénité et soutien.

## Modèle économique

### Marketplace contrôlé (Modèle hybride)

**Phase 1 : Marketplace qualitative avec vérification stricte**

**Structure :**
- Les soignants restent indépendants (auto-entrepreneurs/autónomos)
- Commission de 15-20% sur chaque transaction
- Standards stricts imposés par la plateforme :
  - Formation obligatoire dispensée par QueridoHijo
  - Assurance professionnelle obligatoire
  - Vérifications complètes (identité, antécédents, références)
  - Contrat de partenariat avec clauses qualité
  - Suivi et évaluation continue
  - Possibilité de retirer l'accès en cas de problèmes

**Processus de mise en relation :**
1. Les familles cherchent et consultent les profils de soignants vérifiés
2. QueridoHijo gère la première rencontre obligatoire (gratuite)
3. Si accord mutuel, la famille réserve via la plateforme
4. Système d'avis transparent après chaque prestation
5. Support client et médiation gérés par QueridoHijo

**Phase 2 : Option "QueridoHijo Premium" (évolution future)**
- Proposition d'emploi direct de certains soignants les plus performants
- Service géré de bout en bout pour clients très exigeants
- Double offre : marketplace OU service géré complet

**Avantages du modèle :**
- Scalabilité sans embauche massive
- Contrôle qualité via standards stricts
- Pas de responsabilité employeur directe
- Test rapide du marché
- Flexibilité pour pivoter si nécessaire
- Revenu proportionnel au volume

**Points d'attention légaux :**
- Consultation d'un avocat spécialisé en droit du travail espagnol requise
- Éviter la requalification en salariat déguisé
- Agréments potentiels à obtenir comme "empresa de servicios"

## Fonctionnalités retenues pour le MVP

### Servicios Ofrecidos
- Ayuda a la autonomía
- Ayuda en la vida diaria
- Compañía y vida social
- Presencia nocturna
- Apoyo post-hospitalización
- A definir

### 1. Vérification et confiance
- Système de vérification d'identité (documents d'identité, adresse, casier judiciaire pour les soignants)
- Profils détaillés des soignants (photos, présentation personnelle, expérience avec les personnes âgées, spécialités)
- Avis et notes vérifiés (uniquement les familles ayant utilisé le service)
- Badges de confiance ("Soignant vérifié", "Formation premiers secours", "X années d'expérience", "Certifié aide-soignant")

### 2. Transparence et suivi
- Rencontre préalable obligatoire (favoriser une rencontre gratuite entre soignant/famille/personne âgée avant le début des soins)
- Envoi de nouvelles régulières (le soignant envoie des mises à jour via l'application)

### 3. Social proof
- Témoignages vidéo (familles témoignant de leur expérience)
- Parrainage (réduction si recommandé par un ami ayant utilisé le service)
- Communauté (forum où les familles peuvent échanger leurs expériences)

## Stack Technique
- **Backend**: Symfony 7.1 (PHP 8.3)
- **Frontend**: Tailwind CSS v4 + Alpine.js
- **Base de données**: À définir (PostgreSQL/MySQL)
- **Serveur de développement**: Symfony CLI

## Configuration du projet

### Installation initiale
Le projet a été initialisé avec :
```bash
composer create-project symfony/skeleton:"7.1.*" .
composer require webapp
npm install -D @tailwindcss/cli tailwindcss
```

### Tailwind CSS v4
Configuration dans `assets/styles/app.css` :
```css
@import "tailwindcss";

@theme {
  --color-primary-50: #f0f9ff;
  --color-primary-100: #e0f2fe;
  // ... autres couleurs primary
}
```

**Build CSS** :
```bash
npm run build:css
```

**Watch mode** (pour le développement) :
```bash
npm run watch:css
```

### Alpine.js
Installé via importmap Symfony :
```bash
php bin/console importmap:require alpinejs
```

Configuration dans `assets/app.js` :
```javascript
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
```

### Démarrage du serveur
```bash
symfony server:start --port=8001
# ou
$HOME/.symfony5/bin/symfony server:start --port=8001
```

URL : http://127.0.0.1:8001

## Structure actuelle

### Controllers
- `HomeController.php` : Page d'accueil (route `/`)

### Templates
- `base.html.twig` : Template de base avec intégration Tailwind + Alpine
- `home/index.html.twig` : Landing page complète

### Assets
- `assets/styles/app.css` : Configuration Tailwind CSS v4
- `assets/app.js` : Point d'entrée JavaScript avec Alpine.js
- `public/build/app.css` : CSS compilé par Tailwind (généré)

## Notes importantes
- **SYNCHRONISATION**: Ce fichier doit toujours être synchronisé avec GEMINI.md
- **MISE À JOUR**: Tenir ce fichier à jour avec toutes les évolutions du projet
- Les fonctionnalités comme la messagerie instantanée, géolocalisation temps réel, assurance complète, contrat détaillé, ligne d'urgence 24/7 et protocole d'urgence sont reportées pour une version ultérieure
- **Important Tailwind v4** : Ne pas utiliser `tailwind.config.js` ni `postcss.config.js` - la configuration se fait directement dans le CSS via `@theme`

## Avancement

**⚠️ IMPORTANT - Refactoring Majeur (5 octobre 2025):**
- **MeetingRequest SUPPRIMÉ**: Le système de réunions préalables a été complètement supprimé.
- **Nouveau flux**: Famille → Proposition WorkSchedule directe → Cuidador accepte/refuse → Apparaît dans "Plannings confirmés" + "Mis Familias"/"Mis Cuidadores"
- **WorkSchedule** a maintenant des relations directes avec Family et Caregiver (plus de relation via MeetingRequest)
- **Entité supprimée**: `MeetingRequest.php`, `MeetingRequestRepository.php`, `MeetingRequestAdminController.php`
- **Controllers adaptés**: `WorkScheduleController`, `MessageController`, `FamilyDashboardController`, `CaregiverDashboardController`
- **Templates adaptés**: Tous les templates family et caregiver mis à jour

- [x] Landing page
- [x] Configuration base de données (MySQL + Doctrine)
- [x] Entités User, Family, Caregiver (avec champ address ajouté)
- [x] Système d'authentification (Symfony Security)
- [x] Inscription multi-étapes (3 étapes pour familles, 2 étapes pour soignants - SIMPLIFIÉ)
- [x] **Verificación de email** (token único, bloqueo de login sin verificar)
- [x] Système de connexion/déconnexion avec password visibility toggles
- [x] Dashboard cuidador avec données réelles de BD
- [x] Profil cuidador complet (personal, profesional, certificaciones)
- [x] Système de disponibilidad avec calendario interactivo
- [x] Página de ajustes completa (contraseña, notificaciones, privacidad, cuenta)
- [x] Sistema de certificaciones con upload y visualización
- [x] Eliminación completa de cuenta con cleanup de archivos
- [x] **Sistema de mensajería** entre familias y cuidadores
- [x] **Confirmación de colaboración** (aceptar/rechazar solicitudes)
- [x] **Sistema de plannings semanales** con negociación
- [ ] Système de vérification d'identité (RETIRÉ du MVP initial)
- [ ] Recherche de soignants
- [ ] Système d'avis

## Phase 1 - Base de données et authentification ✅

### Sistema de Verificación de Email ✅
**Implementación completa de verificación por email:**
- Campo `isVerified` (boolean) y `verificationToken` (string) en entidad User
- Servicio `EmailVerificationService`:
  - Genera token único (64 caracteres hex) al registrarse
  - Envía email HTML con link de verificación
  - Verifica token y activa cuenta
- Template de email profesional con diseño responsive
- Bloqueo de login si email no verificado (via EventSubscriber)
- Mensajes flash informativos al usuario
- Ruta `/verificar-email/{token}` para activar cuenta

**Configuración Mailer:**
- Modo desarrollo: `MAILER_DSN=null://null` (emails en profiler)
- Producción: Configurar Gmail/Mailtrap/SMTP en `.env`

### Entités créées
- **User** (classe abstraite) : email, password, firstName, lastName, phone, roles
- **Family** (hérite de User) : address, postalCode, city, needsDescription, elderlySituation
- **Caregiver** (hérite de User) : bio, profilePicture, yearsOfExperience, services, languages, hourlyRate, postalCode, city, address, availability, certifications, isProfileComplete
  - **NOTA**: Campo `interventionZone` ELIMINADO del registro (simplificación)
  - **NOTA**: Campo `languages` ELIMINADO del registro (se puede añadir en perfil después)
  - **NOTA**: Campo `address` AÑADIDO para incluir dirección completa

### Formulaires d'inscription multi-étapes
**Famille (3 étapes) :**
1. Identité : email, mot de passe, prénom, nom
2. Coordonnées : téléphone, adresse, code postal, ville
3. Besoins : situation de la personne âgée, description des besoins

**Soignant (2 étapes - SIMPLIFIÉ) :**
1. Identité : email, mot de passe, prénom, nom, téléphone
2. Perfil completo :
   - Bio, años de experiencia, servicios ofrecidos
   - Dirección, código postal, ciudad
   - Tarifa por hora
   - ✅ Crea cuenta directamente (sin paso 3)

### Routes disponibles
**Public:**
- `/` : Homepage
- `/registro` : Elección del tipo de cuenta
- `/registro/familia/paso-1,2,3` : Registro familia
- `/registro/cuidador/paso-1,2` : Registro cuidador (2 pasos)
- `/verificar-email/{token}` : Verificación de email
- `/iniciar-sesion` : Iniciar sesión
- `/cerrar-sesion` : Cerrar sesión

**Dashboard Cuidador:**
- `/cuidador/dashboard` : Dashboard principal
- `/cuidador/dashboard/perfil` : Mi perfil (édition complète)
- `/cuidador/dashboard/disponibilidad` : Mi disponibilidad (calendario)
- `/cuidador/dashboard/reservas` : Mis reservas
- `/cuidador/dashboard/ajustes` : Ajustes (contraseña, notificaciones, privacidad)

**API Endpoints Cuidador:**
- `POST /api/caregiver/personal-info` : Actualizar info personal
- `POST /api/caregiver/professional-info` : Actualizar info profesional
- `POST /api/caregiver/certifications` : Añadir certificación
- `DELETE /api/caregiver/certifications` : Eliminar certificación
- `GET /api/caregiver/certifications/{name}` : Ver archivo de certificación
- `POST /api/caregiver/availability` : Actualizar disponibilidad
- `DELETE /api/caregiver/delete-account` : Eliminar cuenta completa

## Phase 2 - Dashboard Cuidador ✅

### Dashboard Cuidador
- **Solicitudes**: Muestra solicitudes pendientes desde BD
- **Reuniones de la semana**: Cuenta reuniones de esta semana
- **Conversaciones activas**: Preparado para sistema de mensajería
- **Estadísticas del mes**: Cuenta reuniones del mes actual

### Sistema de Perfil Completo
- **Información Personal**: Editable con Alpine.js (nombre, apellido, teléfono, dirección, ciudad, código postal)
- **Información Profesional**: Bio, experiencia, tarifa, servicios, idiomas (editables)
- **Certificaciones**: Sistema completo de añadir/eliminar/visualizar certificaciones con upload de archivos (PDF/imágenes)
- **Mejoras UX**:
  - Password visibility toggles en todos los campos de contraseña
  - Toast notifications para feedback inmediato
  - Loading states en todas las operaciones async
  - Validación de archivos (tipo, tamaño)

### Sistema de Disponibilidad ✅
- **Calendario interactivo**: Mini calendario mensual con navegación
- **Franjas horarias rápidas**: Mañana, Tarde, Noche, Madrugada
- **Gestión visual**: Badges con horarios configurados
- **Persistencia**: Guardado en BD (campo JSON)
- **Responsive**: Diseño compacto para modal

### Página de Ajustes ✅
**Cambio de Contraseña:**
- Password actual con visibility toggle
- Nueva contraseña con confirmación
- Validación de coincidencia
- Eye icons para mostrar/ocultar contraseñas

**Preferencias de Notificaciones:**
- Toggle switches para email/SMS
- Notificaciones por nuevas solicitudes
- Recordatorios de reuniones
- Mensajes de familias

**Configuración de Privacidad:**
- Visibilidad de perfil público
- Mostrar/ocultar teléfono
- Mostrar/ocultar email

**Eliminación de Cuenta:**
- Botón rojo con confirmación modal
- Elimina:
  - Perfil y datos personales
  - MeetingRequests asociadas
  - Archivos de certificaciones
  - Archivos de verificación
- Logout automático
- Redirección a homepage

### Arquitectura Alpine.js ✅
**Componente principal**: `caregiverDashboard()`
- Centralizado en `/templates/caregiver/_partials/dashboard_script.js.twig`
- Usado en todas las páginas del dashboard via `base_dashboard.html.twig`
- Sistema de `x-ref` para acceder a elementos DOM de forma segura
- Toast notifications globales
- Gestión de modales (certificaciones, disponibilidad, cámara)

**Correcciones realizadas:**
- Fix error `Cannot set properties of null` en certificaciones (uso de `x-ref` en vez de `getElementById`)
- Mejora de reactividad en disponibilidad con spread operator
- Limpieza de formularios usando `this.$refs`

## Phase 3 - Sistema de Mensajería y Colaboración ✅

### Sistema de Mensajería ✅
- **Entidad Message**: sender, recipient, content, isRead, createdAt
- **Vista familia**: `/family/messages` - Lista de conversaciones con cuidadores
- **Vista cuidador**: `/cuidador/messages` - Lista de conversaciones con familias
- **Interfaz de chat**: Mensajes en tiempo real con Alpine.js
- **Indicadores de lectura**: Contador de mensajes no leídos
- **Confirmación de colaboración**: Sistema de aceptar/rechazar solicitudes antes de definir horarios

### Sistema de Plannings Semanales ✅
**Entidad WorkSchedule:**
- Plannings hebdomadaires avec horaires précis (startTime, endTime, durée)
- États: proposed, modified, confirmed, rejected
- Historique complet de toutes les actions (proposals, modifications, acceptations, rejets)
- Messages entre famille et cuidador
- Date de début et date de révision

**Interface de proposition (famille):**
- Timeline visuelle 24h par jour de la semaine
- Horaires flexibles avec validation (durée doit être en heures entières)
- Détection automatique de compatibilité avec disponibilité du cuidador
- Couleurs: vert (compatible), rouge (conflit)
- Pré-remplissage avec planning confirmé lors de modification
- Bannières informatives selon l'état (confirmé, rejeté, modification)

**Interface de révision (cuidador):**
- Vue timeline des horaires proposés
- 3 actions possibles: Accepter, Modifier, Rejeter
- Possibilité d'accepter même avec conflits (avec avertissement)
- Proposition de modifications avec timeline éditable
- Messages personnalisés avec chaque action

**Logique de gestion des plannings:**
- **Planning confirmé + nouvelle proposition**: Création d'un NOUVEAU WorkSchedule (l'ancien reste actif)
- **Sans planning confirmé**: Modification du WorkSchedule existant
- **Accès `/family/horarios/{id}`**:
  - Sans planning confirmé → formulaire de proposition
  - Avec planning confirmé → redirection vers vue confirmée
  - Avec `?modify=1` → formulaire avec planning actuel pré-rempli
- **Historique complet**: Toutes les actions tracées avec timestamps et messages
- **Affichage dans "Mis Reservas"**: Plannings confirmés visibles pour le cuidador

**Routes WorkSchedule:**
- `GET /family/horarios/{meetingRequestId}` : Proposition famille (avec redirection si confirmé)
- `GET /cuidador/horarios/{meetingRequestId}` : Révision cuidador
- `GET /horarios/{meetingRequestId}/confirmed` : Vue planning confirmé
- `POST /api/work-schedule/propose` : Créer/modifier proposition
- `POST /api/work-schedule/{id}/respond` : Répondre (accept/modify/reject)
- `POST /api/work-schedule/{id}/accept-modifications` : Accepter modifications du cuidador

## Prochaines étapes recommandées

### Phase 4 - Dashboard Famille et Recherche (À faire)
1. **Homepage famille**: Vista pública de cuidadores disponibles
2. **Búsqueda y filtros**: Por servicios, ubicación, tarifa, experiencia
3. **Perfiles públicos cuidador**: Vista detallada con disponibilidad
4. **Sistema de solicitud inicial**: Enviar mensaje para primer contacto

### Phase 5 - Sistema de Valoraciones (À faire)
1. Reviews después de colaboración confirmada
2. Sistema de estrellas (1-5)
3. Comentarios verificados
4. Badge "Cuidador recomendado" basado en reviews

### Fonctionnalités retirées du MVP initial
- ❌ **Verificación de identidad con IA**: Demasiado complejo para MVP, se hará verificación manual
- ❌ **Idiomas en registro**: Simplificado, se puede añadir después en perfil
- ❌ **Zona de intervención**: Simplificado, solo código postal y ciudad

### Notas técnicas importantes
- **Tailwind CSS v4**: Paletas completas de colores añadidas (primary, red, green, yellow) en `assets/styles/app.css`
- **Alpine.js**: Usar `x-ref` en vez de `getElementById` para evitar errores de timing
- **Upload de archivos**: Validación en frontend (tipo, tamaño) + backend
- **Base de datos**: Campo `availability` en Caregiver es tipo JSON para almacenar horarios flexibles
- **⚠️ MeetingRequest RETIRADO**: Sistema de reuniones previa eliminado. Ahora: Familia envía WorkSchedule directamente → Cuidador acepta → aparece en "Plannings confirmados" + "Mis Familias"/"Mis Cuidadores". WorkSchedule ahora tiene relaciones directas con Family y Caregiver (no via MeetingRequest)
