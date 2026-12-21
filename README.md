# Lorem

An "Open" social media. Written in PHP Laravel and Bootstrap CSS.

## Test Setup

1. Create a separate database for testing (exampe: `<db_name>_testing`).
2. Copy your `.env` and rename to `.env.testing` and edit the following variables:
  * `APP_ENV=testing`
  * `DB_DATABASE=<db_name>_testing`
3. Run the migration for the testing database `php artisan migrate --env=testing`.
4. `composer run tests` to run all the tests.

# Framework documentations

Clone Laravel documentation.

```bash
git clone --depth 1 https://github.com/laravel/docs docs/laravel-docs
```
