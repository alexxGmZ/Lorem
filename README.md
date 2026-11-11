# laravel-practice

This repository is for practicing Laravel development with the help of AI coding
assistants using OpenCode's free tier models.

The goal of this project/system is still unclear.

## Test Setup

1. Create a separate database for testing (exampe: `<db_name>_testing`).
2. Copy your `.env` and rename to `.env.testing` and edit the following variables:
  * `APP_ENV=testing`
  * `DB_DATABASE=<db_name>_testing`
3. Run the migration for the testing database `php artisan migrate --env=testing`.
4. `composer run tests` to run all the tests.

# Framework documentations

Clone Laravel and Tailwind CSS documentations

```bash
git clone --depth 1 https://github.com/laravel/docs docs/laravel-docs
git clone --depth 1 https://github.com/tailwindlabs/tailwindcss.com docs/tailwind-docs
```
