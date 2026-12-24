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

Do not run Pint after edits — the user formats with the Intelephense formatter. In multi-line arrays, align the `=>` arrows.

## Documentation

Check local clone before web search:
- `docs/laravel-docs/*.md` — Laravel docs; branch `13.x` (app is v12 — verify version-sensitive behavior in `vendor/laravel/framework`).

## Auth & roles

- `user_roles` table (Admin/Staff/Client) + `users.role_id` FK; access via `User::userRole()`.
- Login redirects: Client → `client.profile`, Admin/Staff → `admin.dashboard`, else `home`.
- `admin.dashboard` uses `['auth', 'role:Admin|Staff']`; the `role` alias (`AdminStaff`) takes a pipe-separated list, checks role **names** (Postgres sequences drift), and redirects unauthorized users back (fallback `home`) instead of a 403.
- Tests must create roles via helpers instead of hardcoding role IDs.

## Frontend styling

- Theme is **Everforest** (light/dark), mapped onto Bootstrap 5 tokens in `resources/css/everforest.css` (imported after Bootstrap in `app.css`; blue `primary`). Stay as stock Bootstrap 5 as possible: stock components/utilities, minimal custom CSS, and use theme variables/classes rather than hardcoded colors.
- Livewire + Bootstrap gotcha: never put `d-*` display utilities (`d-none`, `d-flex`, …) on elements with `wire:loading`/`wire:offline`/`wire:dirty` — Bootstrap's `!important` beats Livewire's display toggling. Use Livewire's display modifiers (e.g. `wire:loading.inline-flex`) instead.
- HTML attribute order: `id`, `name`, Alpine/Livewire directives, then other attributes, with `class` last (Bootstrap classes are long).
- Keep Alpine/JavaScript code at the bottom of the Blade template, never inline in HTML attributes.

## Reply length

Be extremely brief. Report the result, not the journey.

- Target 75 words or fewer. Hard cap 150 words, and only for a genuinely multi-part answer.
- Answer in the first sentence. Then stop.
- Give one supporting fact per claim, at most. Cut the rest.
- Do not narrate your process, tool calls, or verification steps. Report a check only when it failed or changed the outcome.
- Do not restate the work you just did. The user reads the diff, the commit, and the PR.
- State a finding once. Never repeat it in a summary or closing line.
- No headings. No tables. Use a list of 5 items or fewer only when the answer is a real list.
- Cut praise, apologies, hedging, and filler such as "great question" or "worth noting".
- Do not explain what you did not do, or list caveats the user did not ask about.
- Do not offer next steps unless the user asks or the work is blocked.
- Expand only when the user asks for detail, or asks you to teach.

> Always add PHPDoc to new functions, except for typical Livewire component functions like `render()` where it's unnecessary.
> Always ask for permission before executing Artisan Tinker code or any direct database operation (queries, direct writes, via CLI or script).

