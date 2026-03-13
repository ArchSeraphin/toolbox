# Guide de déploiement — Voilà Voilà Tools sur Plesk

## Prérequis serveur

| Composant | Version minimum |
|-----------|----------------|
| PHP | 8.2+ (8.3 recommandé) |
| MySQL | 8.0+ |
| Node.js | 18+ (pour le build initial) |
| Composer | 2.x |
| Apache | 2.4+ avec `mod_rewrite` |

### Extensions PHP requises
```
php-mbstring php-xml php-curl php-zip php-gd php-mysql php-bcmath php-json php-fileinfo php-tokenizer
```

---

## 1. Créer le domaine/sous-domaine dans Plesk

1. **Websites & Domains** → **Add Subdomain** (ou domaine)
   - Ex : `tools.voilavoila.tv`
2. **Document root** : `/httpdocs` (par défaut Plesk)
3. **PHP Settings** :
   - Version : **8.2+**
   - Mode : **FPM application served by Apache**
   - `memory_limit` : `256M`
   - `upload_max_filesize` : `10M`
   - `post_max_size` : `12M`
   - `max_execution_time` : `60`

---

## 2. Déployer les fichiers

### Option A — Git (recommandé)

```bash
cd /var/www/vhosts/voilavoila.tv/tools.voilavoila.tv
git clone https://github.com/VOTRE_REPO.git .
```

### Option B — Upload ZIP

Uploader le projet via le File Manager de Plesk et extraire dans `httpdocs/`.

---

## 3. Pointer le document root vers `/public`

**Méthode 1 — Apache & mod_rewrite (déjà en place)**

Le fichier `.htaccess` à la racine redirige déjà vers `public/`. Rien à faire si Apache est configuré pour lire les `.htaccess` (`AllowOverride All`).

**Méthode 2 — Plesk (plus propre)**

1. **Websites & Domains** → votre domaine → **Hosting & DNS** → **Hosting Settings**
2. Changer **Document root** de `httpdocs` à `httpdocs/public`

> La méthode 2 est préférable car elle évite d'exposer la racine du projet.

---

## 4. Installer les dépendances

```bash
cd /var/www/vhosts/voilavoila.tv/tools.voilavoila.tv

# Dépendances PHP (production)
composer install --no-dev --optimize-autoloader

# Dépendances JS + build des assets
npm ci
npm run build

# Le dossier node_modules peut être supprimé après le build
rm -rf node_modules
```

---

## 5. Configurer l'environnement

```bash
cp .env.example .env
```

Éditer `.env` :

```env
APP_NAME="Voilà Voilà Tools"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tools.voilavoila.tv

# Générer la clé
# php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=voilavoila_tools
DB_USERNAME=voilavoila_tools
DB_PASSWORD=VOTRE_MOT_DE_PASSE

FILESYSTEM_DISK=public
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.voilavoila.tv
MAIL_PORT=587
MAIL_USERNAME=noreply@voilavoila.tv
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@voilavoila.tv
MAIL_FROM_NAME="Voilà Voilà Tools"
```

---

## 6. Créer la base de données

Dans Plesk : **Databases** → **Add Database**

- Nom : `voilavoila_tools`
- Utilisateur + mot de passe (reporter dans `.env`)

---

## 7. Initialiser Laravel

```bash
# Générer la clé d'application
php artisan key:generate

# Exécuter les migrations
php artisan migrate --force

# Lien symbolique storage → public
php artisan storage:link

# Cache de production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# (Optionnel) Charger les données de démo
php artisan db:seed --class=DemoSeeder
```

---

## 8. Permissions des dossiers

```bash
# Plesk utilise généralement l'utilisateur du domaine
# Adapter si nécessaire au user Apache/PHP-FPM

chmod -R 775 storage bootstrap/cache
chown -R <plesk-user>:<plesk-group> storage bootstrap/cache
```

Sur Plesk, les permissions sont souvent gérées automatiquement si les fichiers appartiennent au bon utilisateur de domaine.

---

## 9. SSL / HTTPS

1. **Websites & Domains** → votre domaine → **SSL/TLS Certificates**
2. Activer **Let's Encrypt** (gratuit)
3. Cocher **Redirect HTTP to HTTPS**

---

## 10. Tâches planifiées (Cron)

Laravel a besoin d'un cron pour les tâches planifiées et le queue worker.

Dans Plesk : **Websites & Domains** → **Scheduled Tasks** (ou via SSH) :

```bash
# Scheduler Laravel (toutes les minutes)
* * * * * cd /var/www/vhosts/voilavoila.tv/tools.voilavoila.tv && php artisan schedule:run >> /dev/null 2>&1

# Queue worker (traitement des jobs)
# Option 1 : via cron toutes les minutes
* * * * * cd /var/www/vhosts/voilavoila.tv/tools.voilavoila.tv && php artisan queue:work database --stop-when-empty --max-time=55 >> /dev/null 2>&1
```

> **Note** : On utilise `--stop-when-empty --max-time=55` car Plesk ne gère pas nativement les processus longue durée comme Supervisor. Le cron relance le worker chaque minute s'il y a des jobs.

---

## 11. Mises à jour

Script de déploiement à exécuter après chaque `git pull` :

```bash
#!/bin/bash
cd /var/www/vhosts/voilavoila.tv/tools.voilavoila.tv

# Maintenance
php artisan down

# Mettre à jour le code
git pull origin main

# Dépendances
composer install --no-dev --optimize-autoloader

# Assets (si modifiés)
npm ci && npm run build && rm -rf node_modules

# Migrations
php artisan migrate --force

# Caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Remettre en ligne
php artisan up
```

---

## 12. Vérifications post-déploiement

- [ ] Page de login accessible : `https://tools.voilavoila.tv/login`
- [ ] Connexion avec compte de démo : `admin@voilavoila.tv` / `voilavoila`
- [ ] Upload d'images fonctionne (vérifier que `storage/app/public` est linkée)
- [ ] Pages publiques VCard accessibles : `https://tools.voilavoila.tv/{org}/{vcard}`
- [ ] Redirect QR fonctionne : `https://tools.voilavoila.tv/go/{code}`
- [ ] HTTPS actif, pas de mixed content
- [ ] `APP_DEBUG=false` en production

---

## Structure des dossiers sur le serveur

```
tools.voilavoila.tv/
├── .env                  ← Configuration (NE PAS commiter)
├── .htaccess             ← Redirection vers public/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/               ← Document root (si Plesk pointe ici)
│   ├── .htaccess
│   ├── index.php
│   ├── build/            ← Assets compilés (CSS/JS)
│   └── storage → ../storage/app/public  ← Symlink
├── resources/
├── routes/
├── storage/
│   └── app/public/       ← Fichiers uploadés (logos, photos, QR)
│       └── organizations/
│           └── {id}/
│               ├── qr/
│               ├── signatures/
│               └── vcards/
├── vendor/               ← Dépendances Composer
└── _legacy/              ← Anciens outils (référence)
```

---

## Dépannage

| Problème | Solution |
|----------|----------|
| Page blanche / 500 | Vérifier `storage/logs/laravel.log`, permissions de `storage/` |
| CSS/JS non chargés | Vérifier que `npm run build` a été exécuté, que `public/build/` existe |
| Upload échoue | Vérifier `upload_max_filesize` et `post_max_size` en PHP, permissions de `storage/app/public/` |
| Symlink storage cassé | Relancer `php artisan storage:link` |
| "Route not found" | Relancer `php artisan route:cache` |
| Mixed content HTTPS | Vérifier `APP_URL` dans `.env` commence par `https://` |
| Sessions perdues | Vérifier `SESSION_DRIVER=database` et que la table `sessions` existe (`php artisan migrate`) |
