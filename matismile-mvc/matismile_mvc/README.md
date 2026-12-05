# MatiSmile (MVC) - dental clinic booking and locator for Mati City
Stack: HTML, CSS, JavaScript, PHP (plain MVC), MySQL.
APIs: Leaflet + OpenStreetMap tiles, Browser Geolocation, Nominatim, OSRM, PayMongo.

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\matismile`.
2. Start Apache and MySQL in XAMPP.
3. Import `database.sql` (phpMyAdmin > Import, or MySQL Workbench). It includes 3 sample clinics.
4. Open http://localhost/matismile/index.php?r=auth/setup and create your admin. The page locks itself afterwards.
5. Open http://localhost/matismile/

## How the MVC works
Every page goes through `index.php` (front controller): `index.php?r=controller/action`.
`clinic/index` runs `ClinicController::index()` in `app/controllers/ClinicController.php`.

| Folder | Job | Fix here when... |
|---|---|---|
| `app/models/` | Database queries and business rules | data is wrong or a query fails |
| `app/controllers/` | Handles the request, calls models, picks a view | a button or form does the wrong thing |
| `app/views/` | HTML pages (layout in `views/layouts/main.php`) | something looks wrong |
| `app/core/` | Router helpers, base classes, Auth, Database | login/session/security issues |
| `config/` | Database settings, PayMongo key, reservation fee | settings change |
| `public/` | CSS, JavaScript, logo | styling or map behavior |

Admin controllers are named `Admin*Controller` and extend `AdminController`, so only admins can open them.

## Payments
Default is DEMO mode. For real GCash, Maya, and card checkout in test mode, paste your PayMongo test key (sk_test_...) in `config/app.php` and enable `extension=curl` in php.ini.
