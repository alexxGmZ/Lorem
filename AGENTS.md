# AGENTS.md — laravel-practice

Laravel 12 skeleton (`laravel/laravel`), PHP ^8.2, Livewire 4.4, Vite + Tailwind 4, Pest. No CI, no `opencode.json`. Single app, no packages/monorepo.

## Commands

```bash
composer dev              # serve + queue:listen + pail + vite (concurrently) — dev entrypoint
php artisan serve; npm run dev        # or separately; npm run build for prod assets
php artisan migrate       # run pending; rollback: php artisan migrate:rollback
php artisan migrate:fresh # drop all tables + rerun (resets roles/users)
php artisan key:generate  # set APP_KEY in .env (already set locally; --show to print without writing)
./vendor/bin/pest                       # full suite; ./vendor/bin/pest tests/Unit/ExampleTest.php for one file; --filter=Name
./vendor/bin/pint                       # formatter (laravel/pint in require-dev)
php artisan tinker
```

`composer dev` is the non-obvious all-in-one dev command — prefer it over running `serve`/`vite` one-by-one.

> Always add PHPDoc to new functions, except for typical Livewire component functions like `render()` where it's unnecessary.
> Always ask for permission before executing Artisan Tinker code or any direct database operation (queries, direct writes, via CLI or script).

