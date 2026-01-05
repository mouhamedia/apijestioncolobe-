<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).





database/
├── migrations/
│   ├── 2025_01_01_000001_create_roles_table.php
│   ├── 2025_01_01_000002_create_users_table.php
│   ├── 2025_01_01_000003_create_buildings_table.php
│   ├── 2025_01_01_000004_create_apartments_table.php
│   ├── 2025_01_01_000005_create_plans_table.php
│   ├── 2025_01_01_000006_create_modules_table.php
│   ├── 2025_01_01_000007_create_plan_modules_table.php
│   ├── 2025_01_01_000008_create_subscriptions_table.php
│   ├── 2025_01_01_000009_create_subscription_modules_table.php
│   ├── 2025_01_01_000010_create_payments_table.php
│   ├── 2025_01_01_000011_create_payment_reminders_table.php
│   ├── 2025_01_01_000012_create_incidents_table.php
│   ├── 2025_01_01_000013_create_incident_photos_table.php
│   ├── 2025_01_01_000014_create_quotes_table.php
│   ├── 2025_01_01_000015_create_interventions_table.php
│   ├── 2025_01_01_000016_create_messages_table.php
│   ├── 2025_01_01_000017_create_ratings_table.php
│   ├── 2025_01_01_000018_create_spaces_table.php
│   └── 2025_01_01_000019_create_reservations_table.php
│
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── RoleSeeder.php
│   ├── SuperAdminSeeder.php
│   ├── PlanSeeder.php
│   ├── ModuleSeeder.php
│   └── PlanModuleSeeder.php
│
└── factories/
    ├── UserFactory.php
    ├── BuildingFactory.php
    └── IncidentFactory.php
app/
├── Console/
│   └── Commands/
│       └── CheckSubscriptions.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── LogoutController.php
│   │   │
│   │   ├── SuperAdmin/
│   │   │   ├── DashboardController.php
│   │   │   ├── PlanController.php
│   │   │   ├── ModuleController.php
│   │   │   ├── BuildingController.php
│   │   │   └── PaymentController.php
│   │   │
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── SubscriptionController.php
│   │   │   ├── IncidentController.php
│   │   │   ├── ReservationController.php
│   │   │   └── AgentController.php
│   │   │
│   │   ├── Agent/
│   │   │   ├── MissionController.php
│   │   │   └── DevisController.php
│   │   │
│   │   ├── Tenant/
│   │   │   ├── IncidentController.php
│   │   │   ├── ReservationController.php
│   │   │   └── ConciergeController.php
│   │   │
│   │   └── Common/
│   │       ├── MessageController.php
│   │       └── NotificationController.php
│   │
│   ├── Middleware/
│   │   ├── CheckRole.php
│   │   ├── CheckModule.php
│   │   └── CheckSubscription.php
│   │
│   ├── Requests/
│   │   ├── Auth/
│   │   ├── Incident/
│   │   ├── Subscription/
│   │   └── Payment/
│   │
│   └── Resources/
│       ├── UserResource.php
│       ├── IncidentResource.php
│       └── BuildingResource.php
│
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Building.php
│   ├── Plan.php
│   ├── Module.php
│   ├── Subscription.php
│   ├── SubscriptionModule.php
│   ├── Incident.php
│   ├── Payment.php
│   └── Rating.php
│
├── Services/
│   ├── Payment/
│   │   ├── WaveService.php
│   │   ├── OrangeMoneyService.php
│   │   └── PaymentManager.php
│   │
│   ├── NotificationService.php
│   ├── SubscriptionService.php
│   └── FileUploadService.php
│
├── Policies/
│   ├── BuildingPolicy.php
│   ├── IncidentPolicy.php
│   └── PaymentPolicy.php
│
├── Observers/
│   ├── SubscriptionObserver.php
│   └── PaymentObserver.php
│
└── routes/
    └── api.php


# MODELS SUPER ADMIN
php artisan make:model Plan
php artisan make:model Module
php artisan make:model Building
php artisan make:model Subscription
php artisan make:model Payment

# MODELS BUILDING ADMIN
php artisan make:model Apartment
php artisan make:model Tenant
php artisan make:model Agent
php artisan make:model Incident
php artisan make:model Reservation

# MODELS TENANT
php artisan make:model Incident
php artisan make:model Reservation
php artisan make:model Payment

# MODELS AGENT
php artisan make:model Incident
php artisan make:model Intervention

# MODELS COMMUNS
php artisan make:model Message
php artisan make:model Rating







🏠 PropTech SaaS - Gestion Immobilière Multi-Locataires
📝 Description
Ce projet est une plateforme SaaS robuste conçue pour digitaliser la gestion des complexes immobiliers et des résidences. Elle permet aux administrateurs de gérer des abonnements, aux gestionnaires d'immeubles de suivre les paiements et incidents, et aux locataires d'accéder à des services de conciergerie et de maintenance.

Le système repose sur une architecture Multi-Rôles et Modulaire, permettant d'activer ou de désactiver des fonctionnalités selon le plan d'abonnement choisi.

🚀 Fonctionnalités Clés
👤 Gestion Multi-Rôles
Super Admin : Gestion des plans tarifaires, des modules, des immeubles et monitoring global.

Admin Immeuble : Gestion des appartements, des locataires, des agents de maintenance et des abonnements de la résidence.

Agent : Réception des missions, gestion des devis et interventions techniques.

Locataire : Déclaration d'incidents, réservation d'espaces communs, messagerie et paiement du loyer/charges.

🛠 Modules Techniques
Système d'Abonnement : Gestion dynamique des accès via des plans (Basic, Premium, etc.).

Gestion des Incidents : Cycle de vie complet de l'incident (Signalement -> Photo -> Devis -> Intervention -> Notation).

Paiements Intégrés : Support des paiements locaux via Wave et Orange Money.

Système de Réservation : Gestion des espaces communs (salles de sport, parkings, terrasses).

Notifications & Rappels : Automates pour les rappels de paiement et les mises à jour d'interventions.

🏗 Architecture Technique
L'application suit les meilleures pratiques de Laravel :

Pattern Service : Logique métier isolée (ex: PaymentManager, SubscriptionService).

Politiques (Policies) : Sécurité granulaire pour l'accès aux ressources.

Middleware Personnalisés : Contrôle d'accès basé sur les rôles et l'état des abonnements.

API Resources : Standardisation des réponses JSON pour une consommation par un front-end (Vue/React) ou une application mobile.

🛠 Installation Rapide




php artisan tinker

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

// 1. Récupérer l'ID du rôle super_admin
$role = Role::where('name', 'super_admin')->first();

// 2. Créer l'utilisateur
User::create([
    'name' => 'Super Admin',
    'email' => 'superadmin@colobe.com',
    'phone' => '777000000',
    'password' => Hash::make('password'),
    'role_id' => $role->id,
    'building_id' => null,
    'apartment_id' => null,
]);

