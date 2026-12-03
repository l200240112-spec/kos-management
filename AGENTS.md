# Laravel Kos Management

Stock Laravel 13.44 skeleton (PHP 8.3+), no domain features yet beyond the `User` model and welcome page. App code lives under `app/` (PSR-4 `App\`); the frontend entrypoints are `resources/css/app.css` and `resources/js/app.js`. Only web routes exist (`routes/web.php`); `bootstrap/app.php` renders JSON for `api/*` and `expectsJson` requests.

## Setup

```sh
composer setup
```

Installs Composer deps, copies `.env`, generates the key, migrates, then runs `npm install --ignore-scripts` and `npm run build`. `.npmrc` sets `ignore-scripts=true`, so npm lifecycle scripts do not run.

## Commands

- `composer dev` — runs `php artisan dev` (concurrently `artisan serve`, `queue:listen`, and Vite). Database must be migrated first because session/cache/queue are database-backed.
- `composer test` — clears config then runs `php artisan test`. Uses in-memory SQLite per `phpunit.xml`, so it does not touch the dev DB.
- Single test: `php artisan test --filter=<name>` or `php artisan test tests/Feature/<File>.php`.
- Formatting: `vendor/bin/pint` (no composer alias). No typechecker is configured.
- Production assets: `npm run build`.

## Conventions

- Tests use PHPUnit 12, not Pest.
- Follow Laravel 13 model style seen in `app/Models/User.php`: PHP attributes `#[Fillable([...])]` / `#[Hidden([...])]` and a `protected function casts(): array` method — not `$fillable` / `$hidden` / `$casts` properties.
- Default DB is SQLite (`DB_CONNECTION=sqlite`); create `database/database.sqlite` if it is missing before migrating.

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, always on: `antislop`: `.opencode/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.opencode/skills/antislop-ui/SKILL.md`
- Code comments: `antislop-code`: `.opencode/skills/antislop-code/SKILL.md`
- Copy & text: `antislop-copywriting`: `.opencode/skills/antislop-copywriting/SKILL.md`
Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
