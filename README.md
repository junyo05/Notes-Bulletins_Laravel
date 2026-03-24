<<<<<<< HEAD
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
=======
# Notes & Bulletins — UniPortal

Application Laravel de gestion des notes et bulletins académiques (portail étudiant, enseignant, chef de département).

---

## 📋 Ce qui a été accompli

### 1. Correction du serveur de développement
- **Problème :** `php artisan serve` échouait (fichier `server.php` manquant dans Laravel 12).
- **Solution :** Création d’un `server.php` à la racine du projet pour router les requêtes vers `public/index.php`.

### 2. Correction de l’erreur 500 (clé d’application)
- **Problème :** "No application encryption key has been specified".
- **Solution :** Création du fichier `.env`, génération de `APP_KEY` avec `php artisan key:generate`, configuration SQLite et exécution des migrations + seeders.

### 3. Pages rendues fonctionnelles

#### Étudiant
- **Tableau de bord** : stats (moyenne, semestre en cours, bulletins, rapports), notes du semestre, historique des semestres.
- **Mes notes** : liste des notes par cours (TD, TP, examen, finale) avec moyenne du semestre.
- **Mes bulletins** : liste des bulletins avec téléchargement PDF si disponible.
- **Signaler un problème** : formulaire (type, matière optionnelle, description) + liste des signalements avec statut.

#### Enseignant
- **Tableau de bord** : nombre de cours, notes saisies, taux de complétion.
- **Mes cours** : cartes des cours (niveau, statut, progression) ; sélection d’un cours pour saisir les notes (TD, TP, examen) avec calcul automatique de la note finale (20 % / 30 % / 50 %) ; enregistrement et soumission.

#### Chef de département
- **Tableau de bord** : total étudiants, bulletins générés, rapports en attente / résolus.
- **Étudiants** : liste (nom, n° étudiant, niveau, moyenne, statut) + fiche détaillée par étudiant (notes, bulletins, signalements).
- **Bulletins** : formulaire de génération (niveau, semestre, année) ; liste des bulletins ; prévisualisation ; téléchargement PDF.
- **Rapports** : liste des signalements étudiants ; détail + réponse et changement de statut (en revue / résolu).

### 4. Modèles et accesseurs
- **Bulletin** : `student_name`, `level`, `semester`, `average`, `status`, `status_class`.
- **Grade** : `code`, `subject`, `coefficient`, `td`, `tp`, `exam`, `final`, `value` (délégation au cours).
- **Student** : `student_id`, `level`, `current_avg`, `status_class`, `status_label`.
- **Course** : `level`, `grades_total`, `completion_pct`, `status_class`, `status_label`.
- **Report** : `student_name`, `subject`, `subject_name`, `status_label`, `status_class`, `type_label`.

### 5. Vues créées ou corrigées
- `department/bulletin-preview.blade.php` — Prévisualisation d’un bulletin.
- `department/student-show.blade.php` — Fiche détail d’un étudiant.
- `student/bulletins.blade.php` — Page « Mes bulletins » (nav et contenu étudiant).
- `pdf/bulletin.blade.php` — Template pour la génération PDF des bulletins.
- Ajustements des vues département / enseignant / étudiant pour utiliser les bons champs et variables.

### 6. Génération PDF
- Package **barryvdh/laravel-dompdf** ajouté dans `composer.json`.
- Téléchargement PDF des bulletins (département et étudiant) ; si le package n’est pas installé, un message invite à lancer `composer require barryvdh/laravel-dompdf`.

### 7. Sécurité et logique métier
- Middleware `CheckRole` : redirection selon le rôle (student / teacher / department_head).
- Contrôle d’accès : l’étudiant ne voit que ses notes/bulletins ; l’enseignant que ses cours ; le chef de département gère bulletins et rapports.
- Note finale calculée automatiquement (20 % TD, 30 % TP, 50 % examen) à la sauvegarde des notes.

---

## 🛠 Commandes terminal à exécuter (installation complète)

À lancer **à la racine du projet** (`Notes-Bulletins_Laravel-main`).

### 1. Cloner / entrer dans le projet
```bash
cd Notes-Bulletins_Laravel-main
```

### 2. Installer les dépendances PHP
```bash
composer install
```

### 3. Fichier d’environnement et clé
```bash
# Copier .env.example vers .env (si .env n’existe pas)
copy .env.example .env

# Générer la clé d’application
php artisan key:generate
```

### 4. Base de données (SQLite par défaut)
```bash
# Créer le fichier SQLite
# Windows (CMD) :
if not exist database\database.sqlite type nul > database\database.sqlite
# Windows (PowerShell) :
# New-Item -ItemType File -Path database\database.sqlite -Force
# Linux / Mac :
# touch database/database.sqlite

# Lancer les migrations
php artisan migrate --force

# Remplir avec les comptes de test
php artisan db:seed --force
```

### 5. Dépendances front (Vite + Tailwind)
```bash
npm install
npm run build
```

### 6. (Optionnel) PDF — DomPDF
Si le téléchargement des bulletins en PDF est souhaité :
```bash
composer require barryvdh/laravel-dompdf
```

### 7. Lancer l’application
```bash
php artisan serve
```

Puis ouvrir : **http://127.0.0.1:8000**

---

## 👤 Comptes de test (après `db:seed`)

| Rôle              | Email           | Mot de passe  |
|-------------------|-----------------|---------------|
| Étudiant          | passou@test.com | test12        |
| Enseignant        | prof@test.com   | testprof12    |
| Chef de département | dept@test.com | testdept12    |

Sur la page de connexion, choisir le **rôle** correspondant au compte avant de valider.

---

## 📁 Structure des rôles et routes

| Rôle               | Préfixe     | Exemples de pages                          |
|--------------------|------------|---------------------------------------------|
| Étudiant           | `/student` | dashboard, grades, bulletins, report        |
| Enseignant         | `/teacher` | dashboard, courses, saisie des notes        |
| Chef de département | `/department` | dashboard, students, bulletins, reports   |

---

## ✅ Liste des tâches à faire (pour un projet propre et complet)

### Priorité haute
- [ ] **Tester tous les parcours** : connexion chaque rôle, navigation, saisie de notes, génération de bulletins, signalements.
- [ ] **Installer DomPDF** : `composer require barryvdh/laravel-dompdf` pour activer le téléchargement PDF des bulletins.
- [ ] **Ajouter le middleware `auth`** sur les groupes de routes protégés (en plus de `auth.role`) pour une gestion de session cohérente avec Laravel.

### Données et seeders
- [ ] **Enrichir le seeder** : plusieurs étudiants, plusieurs cours par enseignant, notes pour quelques étudiants, bulletins déjà générés pour tester les listes et le PDF.
- [ ] **Créer des seeders dédiés** : `CourseSeeder`, `GradeSeeder`, `BulletinSeeder` (optionnel) pour faciliter les jeux de test.

### Sécurité et validation
- [ ] **Vérifier les Form Requests** : validation centralisée pour login, saisie de notes, génération de bulletins, création/mise à jour de rapports.
- [ ] **Policy ou autorisation** : s’assurer qu’un étudiant ne peut accéder qu’à ses données (bulletins, notes, rapports) même en modifiant l’URL.
- [ ] **Protection CSRF** : déjà en place ; vérifier que tous les formulaires ont `@csrf`.

### UX et messages
- [ ] **Messages flash** : vérifier que les succès/erreurs (`session('success')`, `session('error')`, etc.) sont affichés sur toutes les vues concernées.
- [ ] **Gestion des erreurs 404/500** : personnaliser les vues `errors/404.blade.php` et `errors/500.blade.php` si besoin.
- [ ] **Feedback sur les formulaires** : afficher les erreurs de validation (`@error`) à côté des champs.

### Code et qualité
- [ ] **Nettoyer les commentaires et code mort** : supprimer les blocs commentés inutiles et les anciennes routes commentées.
- [ ] **Nommage cohérent** : vérifier que les noms de variables et de vues sont en anglais ou en français de façon uniforme.
- [ ] **Traductions** : si l’app doit être multilingue, déplacer les chaînes vers `lang/fr.json` (ou équivalent).

### Base de données
- [ ] **Index** : ajouter des index sur les colonnes souvent utilisées en filtre (ex. `students.niveau`, `bulletins.student_id`, `grades.course_id`).
- [ ] **Documenter le passage à PostgreSQL/MySQL** : dans le README ou un fichier `docs/installation.md`, indiquer les variables `.env` à modifier.

### Déploiement et performance
- [ ] **Cache config / routes** : en production, exécuter `php artisan config:cache` et `php artisan route:cache`.
- [ ] **Queue** : si des tâches lourdes (génération de nombreux bulletins PDF) sont ajoutées, les mettre en file avec `QUEUE_CONNECTION=database` (ou redis) et `php artisan queue:work`.
- [ ] **Fichier `.env.example`** : garder à jour avec toutes les variables utilisées (y compris optionnelles).

### Documentation
- [ ] **Commenter les contrôleurs** : docblocks pour les méthodes publiques (rôle, paramètres, réponses).
- [ ] **Document d’architecture** : court résumé des modèles, rôles et flux principaux (optionnel).
- [ ] **Changelog** : tenir un fichier `CHANGELOG.md` pour les versions ou mises à jour importantes.

---

## 🚀 Commandes utiles au quotidien

```bash
# Lancer le serveur
php artisan serve

# Mode développement (serveur + Vite + queue + logs)
composer run dev

# Vider le cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Réexécuter les migrations (attention : efface les données si nécessaire)
php artisan migrate:fresh --seed

# Lister les routes
php artisan route:list
```

---

## 📌 Stack technique

- **PHP** 8.2+
- **Laravel** 12
- **Vite** 7 + **Tailwind CSS** 4
- **SQLite** (développement) / PostgreSQL possible via `.env`
- **barryvdh/laravel-dompdf** (optionnel, pour les PDF)

---

*README mis à jour après mise en place des corrections et des fonctionnalités décrites ci-dessus.*
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
