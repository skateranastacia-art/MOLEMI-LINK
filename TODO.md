# TODO

## Buyer web registration + DB updates
- [ ] Inspect registration backend implementation (Fortify/Jetstream) to persist extra fields into `buyers` table
- [x] Update `resources/views/pages/auth/register.blade.php` to include Buyer fields: phone number + district

- [x] Update `app/Models/Buyer.php` fillable to include `district` (and ensure `phone` matches DB column)

- [x] Add migration to alter `buyers` table: add `phone` and `district` columns (plus optional step/data alignment)

- [x] Wire persistence: ensure web registration stores these fields into `buyers` table


- [ ] Run `php artisan migrate` and verify registration flow


