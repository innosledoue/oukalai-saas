# OUKALAI — SaaS de gestion d'associations 🇨🇮

Plateforme **multi-tenant** standardisée pour digitaliser la gestion des associations (MUDEV, clubs, mutuelles) en Côte d'Ivoire :
cotisations Mobile Money, communication, vote sécurisé, bulletins, transparence financière.

**Stack** : Laravel 13 + Inertia.js 2 + Vue 3 + TypeScript + Tailwind CSS 4 + MySQL/MariaDB + PWA (Workbox)

---

## 📦 Phase 0 — Setup terminé ✓

Cette base inclut :

- ✅ **Multi-tenant par colonne** (`association_id`) avec global scope + middleware
- ✅ **4 rôles RBAC** via Spatie Permission : `super_admin` / `admin` / `moderator` / `member`
- ✅ **Authentification bureau** par email/password (Breeze) + **auth membre par OTP SMS** (driver `log` en dev)
- ✅ **Back-office Super Admin** : CRUD associations
- ✅ **Espace bureau** (workspace) : dashboard avec KPIs membres
- ✅ **PWA membre** : login OTP + carte digitale + bottom tab bar
- ✅ Service Worker auto-généré (Workbox), manifest configuré
- ✅ Sanctum, Maatwebsite Excel, soft delete sur les associations
- ✅ Mode FR par défaut, fuseau Africa/Abidjan, devise XOF

À venir (Phases 1 à 4) : Membres + Import Excel · Campagnes · Paiements Mobile Money (CinetPay/FedPay) · Vote · Documents · Reports.

---

## 🚀 Installation locale (WAMP)

### Prérequis
- PHP **≥ 8.3** (vérifier `php -v` dans la console WAMP)
- Composer 2.x
- Node.js **≥ 20** + npm
- MySQL/MariaDB de WAMP (déjà installé)

### 1. Cloner / installer
```bash
cd C:\wamp64\www\oukalai-saas

# Dépendances PHP
composer install

# Dépendances JS
npm install
```

### 2. Configurer l'environnement
```bash
copy .env.example .env
php artisan key:generate
```

Édite `.env` :
```dotenv
APP_URL=http://localhost:8000
DB_DATABASE=oukalai
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Créer la base MySQL
Dans **phpMyAdmin** (ou ligne de commande) :
```sql
CREATE DATABASE oukalai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Migrer + seeder
```bash
php artisan migrate --seed
php artisan storage:link
```

Cela crée :
- 4 rôles (super_admin, admin, moderator, member) + permissions
- Le super admin OUKALAI initial (cf. `.env` : `SUPER_ADMIN_EMAIL` / `SUPER_ADMIN_PASSWORD`)
  - Par défaut : **admin@oukalai.ci** / **oukalai2026**

### 5. Lancer le serveur de dev
Deux options :

**Option simple** (deux terminaux) :
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

**Option complète** (un seul terminal, sert + queue + logs + vite) :
```bash
composer run dev
```

L'app est disponible sur **http://localhost:8000**.

---

## 🗺️ Cartographie des espaces

| URL                            | Qui ?              | Auth                |
|--------------------------------|--------------------|---------------------|
| `/`                            | Public             | —                   |
| `/login` / `/register`         | Bureau (admin/mod) | Email + password    |
| `/admin/associations`          | Super Admin OUKALAI| Email + password    |
| `/workspace`                   | Admin / Moderator d'asso | Email + password |
| `/member/login`                | Membre             | **OTP par SMS**     |
| `/member/dashboard`            | Membre connecté    | Session web         |

---

## 📂 Architecture des dossiers

```
app/
├─ Http/
│  ├─ Controllers/
│  │  ├─ Admin/AssociationController.php    # super admin
│  │  ├─ Workspace/DashboardController.php  # bureau
│  │  └─ Member/                            # PWA membre
│  │     ├─ OtpAuthController.php
│  │     └─ DashboardController.php
│  ├─ Middleware/
│  │  ├─ EnsureSuperAdmin.php
│  │  └─ EnsureHasAssociation.php           # tenant guard
│  └─ Requests/Admin/
├─ Models/
│  ├─ Association.php
│  ├─ User.php
│  ├─ Commission.php
│  ├─ OtpCode.php
│  ├─ Concerns/BelongsToAssociation.php     # trait multi-tenant
│  └─ Scopes/AssociationScope.php           # global scope
└─ Services/
   └─ OtpService.php                        # génération + envoi OTP

resources/js/
├─ Layouts/
│  ├─ AuthenticatedLayout.vue   # Breeze (bureau / admin)
│  ├─ WorkspaceLayout.vue       # sidebar OUKALAI
│  └─ MemberLayout.vue          # PWA mobile-first
└─ Pages/
   ├─ Welcome.vue
   ├─ Admin/Associations/        # Index, Create, Edit
   ├─ Workspace/Dashboard.vue
   └─ Member/
      ├─ Auth/Login.vue
      ├─ Auth/Verify.vue
      └─ Dashboard.vue

database/migrations/
├─ create_users_table (Laravel)
├─ create_permission_tables (Spatie)
├─ 2026_05_25_create_associations_table.php
├─ 2026_05_25_add_oukalai_fields_to_users_table.php
├─ 2026_05_25_create_commissions_table.php
└─ 2026_05_25_create_otp_codes_table.php
```

---

## 🔐 Multi-tenant : comment ça marche

Chaque entité métier (Commission, et plus tard Campaign, Payment, Vote, Document) :

1. **Use le trait `BelongsToAssociation`** → applique un global scope filtrant par `association_id` du user courant
2. **Pré-remplit `association_id`** automatiquement à la création (depuis `auth()->user()->association_id`)
3. **Les `super_admin`** voient tout (bypass du scope)

Exemple :
```php
use App\Models\Concerns\BelongsToAssociation;

class Campaign extends Model
{
    use BelongsToAssociation;
    // … toutes les queries Campaign::query() filtrent automatiquement par tenant
}
```

---

## 📱 Auth membre par OTP SMS

Flow en 4 étapes :
```
GET  /member/login           → écran saisie téléphone
POST /member/otp/send        → génère + envoie code par SMS
GET  /member/otp/verify      → écran saisie code à 6 chiffres
POST /member/otp/verify      → vérifie + login + redirige /member/dashboard
```

**En dev** (`OTP_DRIVER=log`), le code est écrit dans `storage/logs/laravel.log` :
```
[OTP] SMS to +22507XXXXXXXX: OUKALAI : votre code de connexion est 384921. Valide 5 min.
```

**En prod** : passer `OTP_DRIVER=orange` (Orange SMS API CI) ou `twilio`.
L'implémentation réelle est à compléter dans `app/Services/OtpService.php::sendSms()` (Phase 2).

---

## 🧪 Tests

```bash
php artisan test
```

---

## 🛠️ Commandes utiles

```bash
# Reset complet de la DB + reseed
php artisan migrate:fresh --seed

# Lister les routes
php artisan route:list

# Build production des assets
npm run build

# Lint PHP
./vendor/bin/pint
```

---

## 🚧 Roadmap

| Phase | Statut | Livrables principaux |
|-------|--------|----------------------|
| **0 — Setup** | ✅ Fait | Multi-tenant, auth, rôles, PWA, layouts |
| **1 — MVP Admin** | 🔜 | CRUD membres + import Excel + campagnes |
| **2 — Paiements + Membre** | 🔜 | CinetPay, push notifications, recus PDF |
| **3 — Communication & Vote** | 🔜 | SMS groupé, documents, vote sécurisé |
| **4 — Tests & Lancement** | 🔜 | OWASP, k6, pentest, doc utilisateur |

Voir le fichier `PLAN_DEV_OUKALAI.txt` pour le détail.

---

## 📝 Licence

Propriétaire — © 2026 OUKALAI. Tous droits réservés.
