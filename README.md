# Portail Universitaire Intelligent (PUI)

Application Laravel + React prête pour un portail universitaire intelligent.

## Présentation

PUI est une plateforme API REST sécurisée avec JWT pour la gestion des publications, commentaires, réactions, base officielle et rapports IA factices. Le frontend utilise React + Vite + Tailwind CSS.

## Technologies

- Backend : Laravel 12 compatible
- Base de données : MySQL 8
- Frontend : React 19 + Vite + Tailwind CSS
- Authentification : JWT personnalisé
- Architecture : API REST, Repository Pattern, Service Layer Pattern

## Installation

1. Copier l’environnement :
   ```bash
   cp .env.example .env
   ```

2. Ajuster les variables MySQL dans `.env` :
   - `DB_HOST`
   - `DB_PORT`
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`
   - `JWT_SECRET`

3. Installer les dépendances backend :
   ```bash
   composer install
   ```

4. Installer les dépendances frontend :
   ```bash
   npm install
   ```

5. Générer la clé d’application :
   ```bash
   php artisan key:generate
   ```

6. Exécuter les migrations et les seeders :
   ```bash
   php artisan migrate --seed
   ```

7. Démarrer le projet :
   ```bash
   npm run dev
   php artisan serve
   ```

## Structure des dossiers

- `app/Enums` : constantes métiers (rôles, statuts, types)
- `app/Models` : modèles Eloquent
- `app/Repositories` : accès aux données
- `app/Services` : logique métier et intégration IA factice
- `app/Http/Controllers/API` : contrôleurs REST
- `app/Http/Requests` : validation des requêtes
- `app/Http/Middleware` : JWT et contrôle des rôles
- `app/Http/Resources` : transformation des réponses JSON
- `database/migrations` : migrations MySQL utf8mb4/InnoDB
- `database/factories` : factories de seeders
- `resources/js` : application React
- `resources/views/app.blade.php` : point d’entrée SPA

## Base de données

Tables principales :

- `users`
- `publications`
- `comments`
- `reactions`
- `official_information`
- `ai_reports`
- `notifications`
- `password_reset_tokens`

Chaque table est configurée en `utf8mb4_unicode_ci` et supporte les clés étrangères.

## Points d’intégration IA

L’application comprend un service IA factice (`app/Services/AIService.php`) et la table `ai_reports`.

Méthodes disponibles :

- `analyzePublication()`
- `compareWithOfficialDatabase()`
- `classifyPublication()`

Ces méthodes retournent des données simulées et peuvent être remplacées ultérieurement par une vraie intégration IA.

## Routes API principales

- `POST /api/auth/register`
- `POST /api/auth/login`
- `POST /api/auth/forgot-password`
- `POST /api/auth/reset-password`
- `POST /api/auth/logout`
- `GET /api/auth/profile`
- `GET /api/publications`
- `POST /api/publications`
- `GET /api/publications/{id}`
- `PUT /api/publications/{id}`
- `DELETE /api/publications/{id}`
- `POST /api/comments`
- `PUT /api/comments/{id}`
- `DELETE /api/comments/{id}`
- `POST /api/reactions`
- `GET /api/notifications`
- `POST /api/notifications/{id}/read`
- `GET /api/notifications/unread-count`
- `GET /api/official-information`
- `POST /api/official-information`
- `GET /api/official-information/{id}`
- `PUT /api/official-information/{id}`
- `DELETE /api/official-information/{id}`
- `GET /api/ai-reports`
- `GET /api/ai-reports/{id}`
- `GET /api/admin/stats`
- `GET /api/admin/overview`

> Les endpoints `official-information` et `admin/*` sont réservés aux administrateurs.

## Frontend React

Pages incluses :

- Login
- Register
- Dashboard
- Publications
- Publication Details
- Create Publication
- Edit Publication
- Profile
- Notifications
- Administration
- Official Database

## Notes

- L’intelligence artificielle réelle n’est pas développée.
- Les modules IA sont prêts à être raccordés.
- Le projet est structuré pour être maintenable et extensible.
