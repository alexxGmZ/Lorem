# AGENTS.md — laravel-practice

Laravel 12 skeleton (`laravel/laravel`), PHP ^8.2, Livewire 4.4, Vite + Tailwind 4, Pest. No CI, no `opencode.json`. Single app, no packages/monorepo.

## Commands

```bash
composer dev              # serve + queue:listen + pail + vite (concurrently) — dev entrypoint
php artisan serve; npm run dev        # or separately; npm run build for prod assets
php artisan migrate       # run pending; rollback: php artisan migrate:rollback
php artisan migrate:fresh # drop all tables + rerun (resets roles/users)
php artisan key:generate  # set APP_KEY in .env (already set locally; --show to print without writing)
composer run tests                      # full Pest suite (script in composer.json)
./vendor/bin/pest                       # full suite; ./vendor/bin/pest tests/Unit/ExampleTest.php for one file; --filter=Name
./vendor/bin/pint                       # formatter (laravel/pint in require-dev)
php artisan tinker
```

`composer dev` is the non-obvious all-in-one dev command — prefer it over running `serve`/`vite` one-by-one.

## Documentation

Check local clones before web search:
- `docs/laravel-docs/*.md` — Laravel docs; branch `13.x` (app is v12 — verify version-sensitive behavior in `vendor/laravel/framework`).
- `docs/tailwind-docs/src/docs/*.mdx` — Tailwind v4 docs; filename = URL slug.

## Auth & roles

- `user_roles` table (Admin/Staff/Client) + `users.role_id` FK; access via `User::userRole()`.
- Login redirects: Client → `client.profile`, Admin/Staff → `admin.dashboard`, else `home`.
- `admin.dashboard` uses `['auth', 'admin_staff']`; `AdminStaff` middleware checks role **names**, not IDs (Postgres sequences drift after `RefreshDatabase`) and redirects unauthorized users back (fallback `home`) instead of a 403.
- Tests must create roles via helpers instead of hardcoding role IDs.

> Always add PHPDoc to new functions, except for typical Livewire component functions like `render()` where it's unnecessary.
> Always ask for permission before executing Artisan Tinker code or any direct database operation (queries, direct writes, via CLI or script).

