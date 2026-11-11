# AGENTS.md — laravel-practice

Laravel 12 skeleton (`laravel/laravel`), PHP ^8.2, Livewire 4.4, Vite + Bootstrap 5, Pest. No CI, no `opencode.json`. Single app, no packages/monorepo.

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

Check local clone before web search:
- `docs/laravel-docs/*.md` — Laravel docs; branch `13.x` (app is v12 — verify version-sensitive behavior in `vendor/laravel/framework`).

## Auth & roles

- `user_roles` table (Admin/Staff/Client) + `users.role_id` FK; access via `User::userRole()`.
- Login redirects: Client → `client.profile`, Admin/Staff → `admin.dashboard`, else `home`.
- `admin.dashboard` uses `['auth', 'admin_staff']`; `AdminStaff` middleware checks role **names**, not IDs (Postgres sequences drift after `RefreshDatabase`) and redirects unauthorized users back (fallback `home`) instead of a 403.
- Tests must create roles via helpers instead of hardcoding role IDs.

## Frontend styling

- No custom theme/design in mind — keep the UI as **stock Bootstrap 5** as possible: default look, stock components/utilities, minimal custom CSS.
- Livewire + Bootstrap gotcha: never put `d-*` display utilities (`d-none`, `d-flex`, …) on elements with `wire:loading`/`wire:offline`/`wire:dirty` — Bootstrap's `!important` beats Livewire's display toggling. Use Livewire's display modifiers (e.g. `wire:loading.inline-flex`) instead.

> Always add PHPDoc to new functions, except for typical Livewire component functions like `render()` where it's unnecessary.
> Always ask for permission before executing Artisan Tinker code or any direct database operation (queries, direct writes, via CLI or script).

