# Guide technique de StudioDesk

StudioDesk est construit sur le package `venturedrake/laravel-crm` (Livewire et Mary UI). Il s’installe dans une application Laravel.

## Où chercher
- `src/Models`, `src/Livewire`, `src/Policies` : données, écrans, droits.
- `src/Http/*routes.php` : routes. Le site public est dans `studiodesk-routes.php`.
- `resources/views` : vues, appelées avec le préfixe `laravel-crm::`.
- `resources/views/studiodesk` : thème, listes partagées, page publique.
- `resources/lang/fr` : traductions ; `studio.php` pour les textes StudioDesk.

## Règles
- Noir et blanc, angles droits, actions en texte plutôt qu’en icônes.
- Tout nouveau texte est ajouté en français et en anglais dans `studio.php`.
- Les tables utilisent le préfixe `config('laravel-crm.db_table_prefix')`.
- Les actions sensibles sont protégées par les droits (`@can`, `authorize`).

## Commandes
- `composer test` : tests.
- `composer format` : mise en forme.
