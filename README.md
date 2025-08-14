# Healthcare Symfony Project (Starter)

This is a minimal Symfony starter for a Healthcare admin system (Doctors, Patients, Appointments).
It includes example entities, controllers, and Twig templates.

## Quick start

```bash
composer install
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
symfony server:start -d
```

Then open http://127.0.0.1:8000

## Notes
- This repo uses SQLite by default. You can switch the `DATABASE_URL` in `.env` to MySQL/PostgreSQL.
- No security/auth preconfigured. Add SecurityBundle config as needed.
- Entities are minimal; extend them for your real-world needs.
