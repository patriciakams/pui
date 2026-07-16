# Portail Universitaire Intelligent (PUI)

Application Laravel + React pr�te pour un portail universitaire intelligent.

## Pr�sentation

PUI est une plateforme API REST s�curis�e avec JWT pour la gestion des publications, commentaires, r�actions, base officielle et rapports IA factices. Le frontend utilise React + Vite + Tailwind CSS.

## Technologies

- Backend : Laravel 12 compatible
- Base de donn�es : MySQL 8
- Frontend : React 19 + Vite + Tailwind CSS
- Authentification : JWT personnalis�
- Architecture : API REST, Repository Pattern, Service Layer Pattern

## Installation

1. Copier l�environnement :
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

3. Installer les d�pendances backend :
   ```bash
   composer install
   ```

4. Installer les d�pendances frontend :
   ```bash
   npm install
   ```

5. G�n�rer la cl� d�application :
   ```bash
   php artisan key:generate
   ```

6. Ex�cuter les migrations et les seeders :
   ```bash
   php artisan migrate:fresh --seed
   php artisan migrate --seed
   ```

7. D�marrer le projet :
   ```bash
   npm run dev
   php artisan serve
   ```
 php artisan jwt:secret
 composer require tymon/jwt-auth
  composer dump-autoload
  php artisan package:discover
   php artisan jwt:secret
    php artisan config:clear
## Structure des dossiers

- `app/Enums` : constantes m�tiers (r�les, statuts, types)
- `app/Models` : mod�les Eloquent
- `app/Repositories` : acc�s aux donn�es
- `app/Services` : logique m�tier et int�gration IA factice
- `app/Http/Controllers/API` : contr�leurs REST
- `app/Http/Requests` : validation des requ�tes
- `app/Http/Middleware` : JWT et contr�le des r�les
- `app/Http/Resources` : transformation des r�ponses JSON
- `database/migrations` : migrations MySQL utf8mb4/InnoDB
- `database/factories` : factories de seeders
- `resources/js` : application React
- `resources/views/app.blade.php` : point d�entr�e SPA

## Base de donn�es

Tables principales :

- `users`
- `publications`
- `comments`
- `reactions`
- `official_information`
- `ai_reports`
- `notifications`
- `password_reset_tokens`

Chaque table est configur�e en `utf8mb4_unicode_ci` et supporte les cl�s �trang�res.

## Points d�int�gration IA

L�application comprend un service IA factice (`app/Services/AIService.php`) et la table `ai_reports`.

M�thodes disponibles :

- `analyzePublication()`
- `compareWithOfficialDatabase()`
- `classifyPublication()`

Ces m�thodes retournent des donn�es simul�es et peuvent �tre remplac�es ult�rieurement par une vraie int�gration IA.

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

> Les endpoints `official-information` et `admin/*` sont r�serv�s aux administrateurs.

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

- L�intelligence artificielle r�elle n�est pas d�velopp�e.
- Les modules IA sont pr�ts � �tre raccord�s.
- Le projet est structur� pour �tre maintenable et extensible.
