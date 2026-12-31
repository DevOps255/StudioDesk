# StudioDesk

CRM pour agence digitale, construit sur le package Laravel CRM (licence MIT, voir LICENSE.md).

## Écrans

- `/` : site public ; chaque demande crée un prospect.
- `/inscription` et `/espace` : compte et espace client.
- `/suivi` : prospects par mois.
- Administration et espace client : thème noir et blanc.

## Installation

Dans une application Laravel, déclarer ce dossier comme dépôt Composer `path`, puis `composer require venturedrake/laravel-crm:@dev` et `php artisan laravelcrm:install`.
