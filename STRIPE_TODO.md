# TODO Liste - Système de Paiement Stripe

## ✅ Complété

### Phase 1 : Configuration de base
- [x] Afficher le tarif avec 10% de commission côté famille
  - `Caregiver::getHourlyRateWithCommission()` calculant automatiquement tarif + 10%
  - API endpoints mis à jour pour renvoyer `hourlyRate` (avec commission) et `hourlyRateBase`
- [x] Installer et configurer Stripe SDK
  - Package `stripe/stripe-php v18.0.0` installé
- [x] Configurer les clés API Stripe (test et prod)
  - Variables d'environnement ajoutées dans `.env`
  - Service `StripeService` gérant automatiquement test/prod selon environnement
- [x] Créer l'entité Payment pour suivre les paiements
  - Table `payments` créée avec migration
  - Relations avec Family, Caregiver, WorkSchedule
  - Tracking des montants : total, commission (10%), montant cuidador (90%)
- [x] Implémenter le système de paiement avec Stripe Checkout
  - `PaymentController` avec création de session Stripe
  - Calcul automatique des heures et montants
  - Pages de succès et d'annulation

## 🔄 En cours

### Phase 2 : Interface utilisateur famille
- [x] Ajouter bouton "Pagar" dans la page des plannings confirmés
  - Localisation : `templates/family/caregivers.html.twig`
  - Bouton ajouté avec Alpine.js pour gérer l'état de chargement
  - Intégration Stripe.js complète avec redirection vers Checkout
  - Gestion des erreurs et détection de session expirée
- [ ] Créer page historique des paiements pour les familles
  - Route : `/familia/pagos`
  - Liste tous les paiements (pending, completed, failed, refunded)
  - Filtres par statut et date
  - Possibilité de télécharger les reçus

### Phase 3 : Webhooks Stripe
- [ ] Implémenter endpoint webhook Stripe
  - Route : `/webhook/stripe` (POST, sans authentification)
  - Vérification de la signature avec `STRIPE_WEBHOOK_SECRET`
  - Gérer les événements : `checkout.session.completed`, `payment_intent.succeeded`, `payment_intent.payment_failed`
- [ ] Envoyer notifications email après paiement réussi
  - Email à la famille : confirmation de paiement avec reçu
  - Email au cuidador : notification qu'un paiement a été reçu
- [ ] Gérer les remboursements
  - Endpoint API pour créer un remboursement
  - Mettre à jour statut Payment à 'refunded'

### Phase 4 : Versement aux cuidadors (Stripe Connect)
- [ ] Configurer Stripe Connect
  - Choisir le modèle : Custom (recommended) ou Express
  - Créer compte Connect pour chaque cuidador
- [ ] Ajouter interface d'onboarding Stripe Connect pour cuidadors
  - Page `/cuidador/banco` pour connecter compte bancaire
  - Stockage de `stripeConnectAccountId` dans table Caregiver
- [ ] Implémenter système de payout automatique
  - Créer transfers vers comptes cuidadors après chaque paiement
  - Ou payout hebdomadaire/mensuel selon configuration
- [ ] Dashboard cuidador : voir revenus et historique payouts
  - Afficher solde disponible
  - Liste des paiements reçus
  - Historique des versements sur compte bancaire

### Phase 5 : Admin & Analytics
- [ ] Dashboard admin : vue d'ensemble des paiements
  - Statistiques : revenus totaux, commission plateforme, nb de transactions
  - Graphiques : évolution dans le temps
  - Filtres par période, famille, cuidador
- [ ] Liste des paiements admin
  - Route : `/admin/payments`
  - Table avec tous les paiements
  - Actions : voir détails, rembourser, exporter
- [ ] Rapports financiers
  - Export CSV/PDF des transactions
  - Rapport mensuel automatique par email
- [ ] Gestion des litiges
  - Interface pour gérer les disputes Stripe
  - Historique des remboursements

### Phase 6 : Améliorations & Sécurité
- [ ] Ajouter système de reçus PDF
  - Génération automatique après paiement réussi
  - Téléchargeable depuis historique des paiements
  - Template avec logo et informations légales
- [ ] Implémenter retry logic pour paiements échoués
  - Envoyer rappel email à la famille
  - Bouton pour réessayer le paiement
- [ ] Ajouter support pour d'autres moyens de paiement
  - SEPA Direct Debit (prélèvement)
  - Apple Pay / Google Pay
  - Bancontact (Belgique)
- [ ] Tests automatisés
  - Tests unitaires pour calculs de montants
  - Tests d'intégration avec Stripe (mode test)
  - Tests webhook avec fixtures Stripe

## 📝 Notes importantes

### Configuration Stripe actuelle
```env
STRIPE_PUBLIC_KEY_TEST=pk_test_YOUR_TEST_PUBLIC_KEY
STRIPE_SECRET_KEY_TEST=sk_test_YOUR_TEST_SECRET_KEY
STRIPE_PUBLIC_KEY_PROD=pk_live_YOUR_PROD_PUBLIC_KEY
STRIPE_SECRET_KEY_PROD=sk_live_YOUR_PROD_SECRET_KEY
STRIPE_WEBHOOK_SECRET=whsec_YOUR_WEBHOOK_SECRET
```

### Structure de commission
- **Commission plateforme** : 10% du tarif de base du cuidador
- **Tarif affiché à la famille** : Tarif cuidador + 10%
- **Montant versé au cuidador** : 90% du paiement total

### Exemple de calcul
- Tarif cuidador : 15€/h
- Tarif affiché famille : 16.50€/h (15 + 10%)
- Pour 10h de travail :
  - Famille paie : 165€
  - Commission plateforme : 15€ (10% de 150€)
  - Cuidador reçoit : 150€

### Cartes de test Stripe
- **Succès** : 4242 4242 4242 4242
- **Échec** : 4000 0000 0000 0002
- **Authentification 3D Secure** : 4000 0027 6000 3184
- Date d'expiration : n'importe quelle date future
- CVC : n'importe quel code 3 chiffres

### URLs importantes
- Dashboard Stripe Test : https://dashboard.stripe.com/test
- Dashboard Stripe Prod : https://dashboard.stripe.com/
- Documentation Checkout : https://stripe.com/docs/payments/checkout
- Documentation Connect : https://stripe.com/docs/connect
- Documentation Webhooks : https://stripe.com/docs/webhooks

## ⚠️ CONFIGURATION REQUISE

**IMPORTANT:** Avant de pouvoir tester le système de paiement, vous devez configurer vos vraies clés Stripe dans le fichier `.env` :

```env
# Remplacer les placeholders par vos vraies clés Stripe
STRIPE_PUBLIC_KEY_TEST=pk_test_51... (votre clé publique de test)
STRIPE_SECRET_KEY_TEST=sk_test_51... (votre clé secrète de test)
STRIPE_PUBLIC_KEY_PROD=pk_live_51... (votre clé publique de production)
STRIPE_SECRET_KEY_PROD=sk_live_51... (votre clé secrète de production)
STRIPE_WEBHOOK_SECRET=whsec_... (sera configuré plus tard avec les webhooks)
```

**Comment obtenir vos clés :**
1. Connectez-vous à votre dashboard Stripe : https://dashboard.stripe.com
2. Allez dans "Developers" > "API keys"
3. Copiez la "Publishable key" (pk_test_...) et la "Secret key" (sk_test_...)
4. Collez-les dans votre fichier `.env`

## 🚀 Prochaine session de travail

**Priorité 1 - Tester le flow de paiement :**
1. ✅ Bouton "Pagar" ajouté dans `/family/caregivers`
2. ✅ Stripe.js intégré pour rediriger vers Checkout
3. [ ] Configurer vraies clés Stripe dans `.env`
4. [ ] Tester le flow complet de paiement avec carte de test

**Priorité 2 - Webhooks :**
1. Créer l'endpoint `/webhook/stripe`
2. Implémenter gestion de `checkout.session.completed`
3. Envoyer emails de confirmation

**Priorité 3 - Historique des paiements :**
1. Créer page `/familia/pagos`
2. Lister tous les paiements de la famille
3. Afficher statuts et montants

## 📂 Fichiers créés/modifiés

### Entités
- `src/Entity/Caregiver.php` - Ajout `getHourlyRateWithCommission()`
- `src/Entity/Payment.php` - Nouvelle entité pour tracking paiements

### Services
- `src/Service/StripeService.php` - Service de gestion Stripe

### Contrôleurs
- `src/Controller/PaymentController.php` - Gestion paiements et callbacks
- `src/Controller/FamilyDashboardController.php` - Mise à jour API tarifs

### Repositories
- `src/Repository/PaymentRepository.php` - Repository Payment

### Templates
- `templates/payment/success.html.twig` - Page succès paiement
- `templates/family/caregivers.html.twig` - Ajout bouton "Pagar" et script Alpine.js

### Configuration
- `.env` - Ajout variables Stripe
- `migrations/Version20251010163156.php` - Migration table payments

### Base de données
- Table `payments` créée avec colonnes :
  - Relations : family_id, caregiver_id, work_schedule_id
  - Stripe : stripe_session_id, stripe_payment_intent_id
  - Montants : amount, platform_commission, caregiver_amount
  - Statut : status (pending/completed/failed/refunded)
  - Dates : created_at, completed_at

## 🐛 Issues connus

- Extension PHP `curl` manquante en dev (ignorée avec `--ignore-platform-req`)
  - À installer en prod : `sudo apt-get install php8.3-curl`
- Migrations anciennes supprimées (références à MeetingRequest obsolète)
  - `Version20251005203040.php` - supprimée
  - `Version20251006200007.php` - supprimée

## 💡 Idées futures

- **Abonnements mensuels** : Permettre aux familles de payer mensuellement au lieu de par session
- **Pourboires** : Option pour la famille de laisser un pourboire au cuidador
- **Split payment** : Permettre à plusieurs membres de la famille de partager le paiement
- **Facturation automatique** : Génération de factures mensuelles pour les entreprises
- **Programme de fidélité** : Réductions pour les familles fidèles
- **Assurance** : Intégrer une assurance optionnelle dans le paiement
