# YASRA TEX — Document Technique & Mise en Production

## 1. Déploiement Serveur (Production)
1. Copier le projet dans `/var/www/yasratex/backend`.
2. Installer les dépendances :
   ```sh
   composer install --no-dev --optimize-autoloader
   ```
3. Configurer `.env` :
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://votre-domaine.dz`
   - `SESSION_LIFETIME=480`
   - `DB_*` avec les identifiants de production
4. Initialiser l'application :
   ```sh
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
5. Configurer Nginx/Apache avec HTTPS (Certbot / Let's Encrypt) pointant vers `public/`.

## 2. Sécurité & Comptes
- Créer les comptes réels depuis l'interface **Utilisateurs** (Admin).
- Désactiver les comptes de démonstration :
  ```sh
  php artisan yasratex:disable-demo
  ```

## 3. Sauvegarde & Restauration Quotidienne
- Script fourni : `scripts/backup.sh` (sauvegarde compressée `.sql.gz`, rétention 30 jours).
- Exemple de tâche cron quotidienne à 02h00 :
  ```cron
  0 2 * * * DB_PASSWORD='***' /var/www/yasratex/backend/scripts/backup.sh >> /var/log/yasratex-backup.log 2>&1
  ```
- **Test de restauration** sur une base de test :
  ```sh
  gunzip < /var/backups/yasratex/client_trx_YYYYMMDD_HHMMSS.sql.gz | mysql -u root -p client_trx_test
  ```

## 4. Maintenance
- **Durée** : 2 mois de maintenance corrective offerts à compter de la mise en production.
- **Périmètre** : correction des anomalies mineures, assistance à l'exploitation et vérification des sauvegardes.
