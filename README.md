# YASRA TEX – Backend (Laravel)

Application web de gestion hôtelière et de livraisons.

## Prérequis

- PHP 8.2+ (testé avec PHP 8.5)
- Composer
- Base de données (SQLite par défaut en développement, MySQL/PostgreSQL en production)

## Installation et lancement

1. Cloner le dépôt et accéder au dossier `backend` :
   ```sh
   cd backend
   ```

2. Installer les dépendances PHP :
   ```sh
   composer install
   ```

3. Configurer l'environnement :
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   Configurer `DB_*` et `SESSION_LIFETIME=480` (8 heures) dans `.env`.

4. Exécuter les migrations et le seeder de démonstration :
   ```sh
   php artisan migrate --seed
   ```

5. Démarrer le serveur local :
   ```sh
   php artisan serve
   ```
   Ouvrir `http://127.0.0.1:8000`.

## Comptes de démonstration (Seed)

Le seeder crée un compte par rôle avec le mot de passe défini dans `SEED_DEMO_PASSWORD` (par défaut `YasraTex2026!`) :

- **Admin** : `admin@yasratex.dz`
- **Commerciale** : `sara@yasratex.dz`
- **Livreur** : `ahmed@yasratex.dz`

## Tests

```sh
php artisan test --filter=Sprint1FoundationTest
```
