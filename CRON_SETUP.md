# Configuration des Tâches Cron

## Nettoyage automatique des paiements expirés

Cette tâche supprime automatiquement les paiements pending de plus de 60 minutes.

### Installation du Cron Job

1. **Ouvrir l'éditeur crontab:**
```bash
crontab -e
```

2. **Ajouter la ligne suivante:**
```bash
# Nettoyer les paiements expirés toutes les 15 minutes
*/15 * * * * cd /home/carolynefernandez/Projects/queridoHijo && php bin/console app:cleanup-expired-payments >> var/log/cron_cleanup_payments.log 2>&1
```

### Explication

- `*/15 * * * *` : Exécuter toutes les 15 minutes
- `cd /home/carolynefernandez/Projects/queridoHijo` : Aller dans le répertoire du projet
- `php bin/console app:cleanup-expired-payments` : Exécuter la commande de nettoyage
- `>> var/log/cron_cleanup_payments.log 2>&1` : Enregistrer les logs

### Alternatives de fréquence

**Toutes les 5 minutes (plus réactif):**
```bash
*/5 * * * * cd /home/carolynefernandez/Projects/queridoHijo && php bin/console app:cleanup-expired-payments >> var/log/cron_cleanup_payments.log 2>&1
```

**Toutes les 30 minutes (moins de charge):**
```bash
*/30 * * * * cd /home/carolynefernandez/Projects/queridoHijo && php bin/console app:cleanup-expired-payments >> var/log/cron_cleanup_payments.log 2>&1
```

**Toutes les heures:**
```bash
0 * * * * cd /home/carolynefernandez/Projects/queridoHijo && php bin/console app:cleanup-expired-payments >> var/log/cron_cleanup_payments.log 2>&1
```

### Vérifier les logs

Pour voir les logs d'exécution:
```bash
tail -f var/log/cron_cleanup_payments.log
```

### Tester manuellement

Pour tester la commande manuellement:
```bash
php bin/console app:cleanup-expired-payments
```

### Désactiver le cron

Pour désactiver, ouvrir `crontab -e` et commenter la ligne avec `#`:
```bash
# */15 * * * * cd /home/carolynefernandez/Projects/queridoHijo && php bin/console app:cleanup-expired-payments >> var/log/cron_cleanup_payments.log 2>&1
```

## Logique de la commande

La commande `app:cleanup-expired-payments` :

1. Cherche tous les paiements avec status `pending`
2. Dont la date de création est > 60 minutes
3. Affiche la liste des paiements trouvés
4. Les supprime de la base de données
5. Affiche un résumé

### Pourquoi supprimer après 60 minutes?

Les sessions Stripe Checkout expirent après 24 heures, mais pour éviter d'encombrer la base de données avec des paiements abandonnés, on nettoie après 60 minutes. Cela laisse suffisamment de temps à l'utilisateur pour compléter son paiement tout en gardant la base propre.

### Production

En production, assure-toi que:
- Le chemin vers le projet est correct
- Le répertoire `var/log` existe et est accessible en écriture
- Le cron s'exécute avec le bon utilisateur (celui qui a accès au projet)
