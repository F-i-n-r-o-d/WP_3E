# Crosshair-bridge-laravel

A rebuild of [Crosshair Bridge](https://github.com/spartytech/Crosshair-Bridge) on Laravel, with a database behind it.

The original is a client-side React app with two tools:

- **Crosshair** converts crosshairs from CS2, Valorant, Overwatch 2 and custom designs into transparent PNGs for **Kovaak's** and **Aim Lab**.
- **Sensitivity** converts mouse sensitivity between CS2, Valorant, Overwatch 2, Apex Legends, Call of Duty, Rainbow Six Siege and Fortnite.

It stores everything in the browser's `localStorage`. This project keeps both tools working the same way, then adds user accounts and a database so crosshairs and sensitivity setups can be saved, reopened on any device and shared by link.

The work is split into steps. Each step has its own branch and its own section in the [step log](#step-log) below, describing what was done and how it works.

## Assignment rules

This is a school project. The rules:

1. The finished app goes on GitHub, in a folder named after the author's surname.
2. Commits and pull requests are required.
3. The app is a Laravel application built as MVC.
4. The last pull request is due before the first lesson after the Christmas holidays.
5. It has a simple registration and login.

How the project meets them:

- **MVC:** models are Eloquent classes in `app/Models`, controllers are in `app/Http/Controllers`, and the views are React pages in `resources/js/pages`, which controllers render with Inertia (`Inertia::render()`).
- **Registration and login:** the Laravel React starter kit's authentication (Laravel Fortify), translated to Czech in step 5.
- **Commits and pull requests:** see [Workflow](#workflow).

## Workflow

Development happens in this repository. After each merged step, `main` is copied into the author's folder of the shared class repository [F-i-n-r-o-d/WP_3E](https://github.com/F-i-n-r-o-d/WP_3E), at `chaloupka/Crosshair-bridge-laravel/`, on the branch `chaloupka_my_first_branch`. The teacher merges that branch into the class repository's `main` through a pull request.

The teacher squash-merges pull requests: the whole pull request becomes one commit on the class repository's `main`. The branch's own commits never become part of `main`'s history, so GitHub would compare a new pull request against an old starting point and show every earlier step again. Merging `main` into the branch first moves that starting point to the current `main`. Each copy is made like this, in the local clone of the class repository (`C:\Users\TheSp\WP_3E`):

```bash
git fetch origin
git checkout chaloupka_my_first_branch
# move the starting point of the pull request to the current main
git merge origin/main
# replace the app folder with this repository's main
git fetch C:/Users/TheSp/Crosshair-bridge-laravel main
git rm -r -q chaloupka/Crosshair-bridge-laravel
git read-tree --prefix=chaloupka/Crosshair-bridge-laravel/ -u FETCH_HEAD^{tree}
git commit -m "Update Crosshair-bridge-laravel to step N"
git push origin chaloupka_my_first_branch
```

The pull request then shows only what changed since the last merged pull request, and the push never has to overwrite anything on GitHub. The detailed history of every step stays in this repository. Until step 6, the copy was made with `git subtree pull`.

- Every step is done on its own branch, named `step-N-short-name` (for example `step-3-ui`).
- A step's branch is merged into `main` with a merge commit (`git merge --no-ff`), which is what accepting a pull request does on GitHub. `main` only ever receives merges.
- Step branches are kept after merging, so the history shows where each step started and ended.

See the history with:

```bash
git log --oneline --graph --all
```

## Stack

| Part     | What                                                       |
| -------- | ---------------------------------------------------------- |
| Backend  | Laravel 13, PHP 8.5                                        |
| Frontend | React 19, TypeScript, Tailwind CSS 4, via Inertia.js v3    |
| Build    | Vite+ (`vp`), which also bundles Vitest for the JS tests   |
| Database | SQLite locally (`database/database.sqlite`)                |
| Auth     | Laravel Fortify (email and password), from the starter kit |
| Tests    | PHPUnit (PHP), Vitest (TypeScript)                         |
| AI tools | Laravel Boost (guidelines, MCP server, agent skills)       |

The app's interface is in Czech, like the original.

## Getting started

You need PHP 8.3+ (this machine has 8.5 from [php.new](https://php.new)), Composer and Node.js with npm.

First time, on a fresh clone:

```bash
composer run setup
```

This installs PHP and npm packages, creates `.env`, generates the app key, runs the database migrations and builds the frontend.

Then, every time you work on it:

```bash
composer run dev
```

and open http://localhost:8000. This runs the Laravel server, the queue worker and the Vite dev server together. Stop it with `Ctrl+C`.

## Commands

| Command               | What it does                                                    |
| --------------------- | --------------------------------------------------------------- |
| `composer run dev`    | everything needed for development, at http://localhost:8000     |
| `npm test`            | TypeScript tests (code parsers, pixel layout, sensitivity math) |
| `php artisan test`    | PHP tests (pages, auth, later the database features)            |
| `composer test`       | PHP style check, PHPStan and PHP tests                          |
| `npm run check`       | formats and lints the TypeScript (`npm run check:fix` to fix)   |
| `npm run types:check` | TypeScript type check only                                      |
| `npm run build`       | production build of the frontend into `public/build`            |
| `php artisan migrate` | applies new database migrations                                 |

## Roadmap

| Step | Goal                                                                                                                          | Status  |
| ---- | ----------------------------------------------------------------------------------------------------------------------------- | ------- |
| 1    | Project foundation: Laravel app, name, git repository, this README                                                            | done    |
| 2    | Port the conversion logic (code parsers, pixel model, sensitivity)                                                            | done    |
| 3    | Port the UI: both tools as pages, same look and behavior as before                                                            | done    |
| 4    | Database design: tables, models and factories for saved items                                                                 | done    |
| 5    | Accounts in Czech: register, log in, profile, password, delete account                                                        | done    |
| 6    | Save crosshairs to your account, reopen, rename, delete; "My saved" page; PHP code parsers checking saved codes on the server | done    |
| 7    | Save sensitivity setups to your account                                                                                       | done    |
| 8    | Sharing: public link for a crosshair, gallery of public crosshairs                                                            | next    |
| 9    | Hand-in: push to the shared class repository in the surname folder, open the pull requests                                    | planned |
| 10   | Optional, after the deadline: deploy to Laravel Cloud                                                                         | planned |

Step 9 has to be finished before the first lesson after the Christmas holidays.

Step 5 was done before step 4, so that registration and login, which the assignment requires, were finished early. The "My saved" page moved from step 5 to step 6, because it needs the database.

The tools stay usable without an account at every step. An account only adds saving to the database and sharing.

## Step log

### Step 1: Project foundation

**Goal:** a working Laravel application with the right name, under version control, with a plan.

**What was done**

1. Installed PHP 8.5, Composer and the Laravel installer with [php.new](https://php.new). The php.new script did not finish on this machine, so the Laravel installer was installed with `composer global require laravel/installer`, and these two folders were added to the user `PATH`:
    - `%USERPROFILE%\.config\herd-lite\bin` (PHP and Composer)
    - `%APPDATA%\Composer\vendor\bin` (the `laravel` and `cloud` commands)
2. Created the app with the Laravel React starter kit:
    ```bash
    laravel new example-app --database=sqlite --react --npm --boost --no-interaction
    ```
    - `--react` gives React + TypeScript + Inertia + Tailwind 4, the same frontend stack as the original, plus ready-made login and registration.
    - `--database=sqlite` keeps the database in one file, `database/database.sqlite`, so nothing else has to be installed.
    - `--boost` installs Laravel Boost: guidelines for AI assistants (`AGENTS.md`), an MCP server and skills in `.claude/skills`.
3. Installed the Laravel Cloud CLI (`composer global require laravel/cloud-cli`) and its agent skill (`cloud skills:install`) for the optional deploy in step 10.
4. Renamed the project to **Crosshair-bridge-laravel**:
    - folder `C:\Users\TheSp\Crosshair-bridge-laravel`
    - Composer package `spartytech/crosshair-bridge-laravel` in `composer.json`
    - `APP_NAME="Crosshair Bridge"` in `.env` and `.env.example`, which is the name shown in the browser tab and in emails
5. Created the git repository on branch `main`. The first commit is the untouched starter kit, so every later change can be compared against it. This step's commits are on branch `step-1-foundation`.
6. Wrote this README.

**How it works**

- Laravel serves every page. A route in `routes/web.php` names a React page in `resources/js/pages`, and Inertia renders it in the browser, so there is no separate API to maintain.
- `.env` holds machine-specific settings and secrets and is not committed. `.env.example` is the committed template.
- The AI-assistant files (`AGENTS.md`, `CLAUDE.md`, `.claude/`, `.mcp.json`, `boost.json`) are ignored by git on purpose, as the starter kit sets it up. On another machine, run `php artisan boost:install` to recreate them.

**Check it**

```bash
composer run dev
```

The starter kit's welcome page opens at http://localhost:8000. `php artisan test` passes all 42 tests.

### Step 2: Conversion logic

**Goal:** bring over everything from the original that does the actual work, without any UI yet, and prove with the original tests that it still gives the same results.

**What was done**

1. Copied the pure logic (code that has no React in it) from the original `src/` into `resources/js/lib/`, split into one folder per tool:

    | Original (`src/`)     | Now (`resources/js/lib/`)    |
    | --------------------- | ---------------------------- |
    | `lib/types.ts`        | `crosshair/types.ts`         |
    | `lib/defaults.ts`     | `crosshair/defaults.ts`      |
    | `lib/cs2Code.ts`      | `crosshair/cs2-code.ts`      |
    | `lib/valorantCode.ts` | `crosshair/valorant-code.ts` |
    | `lib/models.ts`       | `crosshair/models.ts`        |
    | `lib/geometry.ts`     | `crosshair/geometry.ts`      |
    | `lib/render.ts`       | `crosshair/render.ts`        |
    | `lib/utils.ts`        | `crosshair/utils.ts`         |
    | `games/index.ts`      | `crosshair/games/index.ts`   |
    | `games/types.ts`      | `crosshair/games/types.ts`   |
    | `state.ts`            | `crosshair/state.ts`         |
    | `test/codes.test.ts`  | `crosshair/codes.test.ts`    |
    | `lib/sens.ts`         | `sensitivity/sens.ts`        |
    | `sensState.ts`        | `sensitivity/state.ts`       |
    | `test/sens.test.ts`   | `sensitivity/sens.test.ts`   |

2. Renamed files to kebab-case (`cs2-code.ts`), which is what the starter kit uses, and updated the imports.
3. Reformatted them to the project's style (4 spaces, 80 columns) with `vp fmt`. Only whitespace and line breaks changed.
4. Fixed the two lint warnings the project's stricter linter found. Neither changes behavior:
    - `cs2-code.ts`: `[...body].reverse()` became `body.split('').reverse()`. CS2 codes are plain ASCII, so both split the same way.
    - `codes.test.ts`: `new Array(18).fill(0)` became `Array.from({ length: 18 }, () => 0)`.
5. Added `npm test`, which runs the tests with Vitest (bundled in Vite+, so no new package).

Nothing uses this code yet. Step 3 connects it to the pages. This step's commit is on branch `step-2-conversion-logic`.

**How it works**

Crosshair tool, from a share code to a PNG:

1. **Parse.** `parseCS2()` (`cs2-code.ts`) decodes a CS2 share code: base-57 text into bytes, a checksum check, then the bytes into values like size, gap and color. `parseValorant()` (`valorant-code.ts`) reads Valorant's `key;value;…` profile code. Overwatch 2 has no share code, so its values are entered by hand.
2. **Describe each game.** `games/index.ts` lists each game's fields, defaults, sample code and parser with `defineGame()`. The page builds its form from this, so adding a field means editing only this file.
3. **Convert to pixels.** `models.ts` turns one game's values into a `CrosshairModel`, a game-independent description in pixels for a given screen height: arm thickness, length, gap, dot, circle and outline. Each game has its own rules. For example, CS2 sizes are pixels for the screen height stored in the code, so they are rescaled to your height, while Valorant only rescales from 1080p when its toggle is on.
4. **Lay out.** `geometry.ts` places the model on whole pixels so the PNG stays sharp, with no half-pixel blur.
5. **Draw.** `render.ts` draws the layout onto a canvas and exports a transparent PNG. This is the only file that needs a browser.
6. **Remember.** `state.ts` holds the tool's state (game, values, codes, resolution). `reviveState()` merges whatever was saved earlier with the current defaults, so an old or damaged save never breaks the page.

Sensitivity tool:

- Every game turns the camera by a fixed angle per mouse count at sensitivity 1, its **yaw** (`sens.ts`), for example CS2 0.022° and Valorant 0.07°.
- To feel the same, the mouse distance per full 360° turn must stay the same:
  `new sensitivity = sensitivity × yaw(from) × DPI(from) / (yaw(to) × DPI(to))`.
- `cmPer360()` gives that distance: `360 / (yaw × sensitivity × DPI) × 2.54` cm.
- `state.ts` holds the input (game, sensitivity, DPI) and throws away invalid saved values.

**Check it**

```bash
npm test
```

All 18 tests from the original pass: CS2 codes (including legacy `CSGO-` codes and checksum errors), Valorant codes, pixel layout, and sensitivity conversion. `npm run check` and `npm run types:check` pass too.

### Step 3: UI

**Goal:** both tools work in the Laravel app and look and behave like the original, without an account.

**What was done**

1. Fixed the [Workflow](#workflow) section of this README. It still said the repository stays local until the end, but it was already copied into the class repository after step 2.
2. Added two controllers, which are the "C" of MVC for the tools:
    - `CrosshairController` renders the page `crosshair` at `/` (route name `home`).
    - `SensitivityController` renders the page `sensitivity` at `/citlivost` (route name `sensitivity`).

    The original switched tools with the address hash (`#citlivost`). Now each tool has a real address that Laravel serves.

3. Removed the starter kit's welcome page (`pages/welcome.tsx`). The crosshair tool is the home page now.
4. Copied the original components into `resources/js/components/bridge/`, renamed to kebab-case (`CodeInput.tsx` → `code-input.tsx`, `Header.tsx` → `tool-header.tsx`). The two original pages became Inertia pages `pages/crosshair.tsx` and `pages/sensitivity.tsx`.
5. Added the layout `layouts/tool-layout.tsx`: the page frame with the Crosshair Bridge heading and the tool switch. The header also has **Přihlásit se** and **Registrace** links, or **Můj účet** when logged in, so the login and registration are reachable from the home page. `app.tsx` gives these two pages no starter-kit layout, because that layout has a sidebar meant for logged-in users.
6. Brought over the original colors in `resources/css/app.css` with a `cb-` prefix (`bg-cb-surface`, `text-cb-muted`, `border-cb-line`, `bg-cb-accent`…). Without the prefix, the original's `muted` and `accent` would have overwritten the starter kit's colors of the same name and changed the look of the login and settings pages.
7. Dark mode now follows the starter kit's `.dark` class instead of the original's own switch, so the appearance setting (Settings → Appearance) changes the tools too.
8. Added the original fonts (Barlow Condensed, IBM Plex Sans, JetBrains Mono) to `vite.config.ts`. Vite downloads them from Bunny Fonts at build time and serves them from the app, like the starter kit's own font.
9. Moved the localStorage hook to `hooks/use-persistent-state.ts`, with two changes:
    - It also saves when the page is left. Switching tools now loads another Inertia page, so without this the last change from the last 250 ms would be lost.
    - It no longer writes to a ref during rendering, which the project's React Compiler lint rules forbid.
10. Added `tests/Feature/ToolPagesTest.php`: guests and logged-in users can open both tools, and each address renders the right page.

**How it works**

1. The browser asks for `/citlivost`.
2. `routes/web.php` sends it to `SensitivityController`, which returns `Inertia::render('sensitivity')`.
3. On the first visit, Laravel sends the HTML page from `resources/views/app.blade.php` with the page name inside. On later clicks, Inertia's `<Link>` asks for the same address in the background and gets only JSON with the page name, then swaps the page without reloading.
4. React draws `pages/sensitivity.tsx` in `ToolLayout`. The values still live in the browser's `localStorage` under the same keys as the original (`crosshair-bridge-v1`, `crosshair-bridge-sens-v1`). The database comes in steps 4, 6 and 7.

The links in the header use [Wayfinder](https://github.com/laravel/wayfinder): `home()` and `sensitivity()` from `@/routes` are generated from the route names in `routes/web.php`, so a changed address in PHP shows up as a type error in TypeScript instead of a broken link.

**Check it**

```bash
composer run dev
```

- http://localhost:8000 shows the crosshair tool. **Ukázka** loads a sample code, the preview and both PNG downloads work.
- **Citlivost** switches to http://localhost:8000/citlivost without reloading the page.
- **Registrace** and **Přihlásit se** open the starter kit's forms, which are still in English until step 5.

`php artisan test` passes 45 tests, `npm test` passes 18. `npm run check`, `npm run types:check` and `npm run build` pass.

### Step 4: Database design

**Goal:** tables, models and factories for what a user can save: crosshairs (FR-12, step 6) and sensitivity setups (step 7).

Done after step 5, see [Roadmap](#roadmap). Nothing in the browser changes yet. Steps 6 and 7 add the pages that use these tables.

**What was done**

1. Created the models with `php artisan make:model Crosshair -mf` and `php artisan make:model SensitivitySetup -mf`. `-mf` also creates the migration and the factory.
2. The `crosshairs` table:

    | Column       | Type                | What it holds                                                                 |
    | ------------ | ------------------- | ----------------------------------------------------------------------------- |
    | `id`         | number              |                                                                               |
    | `user_id`    | number, foreign key | who saved it; deleting the user deletes their crosshairs                      |
    | `name`       | text, max 60        | the name the user gives it                                                    |
    | `game`       | text, max 16        | `cs2`, `val`, `ow` or `custom`, the same ids as the crosshair page            |
    | `settings`   | JSON                | the game's form values, for example `{"color": "#00ffff", "thickness": 2, …}` |
    | `code`       | long text, optional | the share code it was loaded from, for games that have one (CS2, Valorant)    |
    | `created_at` | date                |                                                                               |
    | `updated_at` | date                |                                                                               |

3. The `sensitivity_setups` table:

    | Column        | Type                   | What it holds                                                            |
    | ------------- | ---------------------- | ------------------------------------------------------------------------ |
    | `id`          | number                 |                                                                          |
    | `user_id`     | number, foreign key    | who saved it; deleting the user deletes their setups                     |
    | `name`        | text, max 60           | the name the user gives it                                               |
    | `source_game` | text, max 16           | `cs2`, `val`, `ow`, `apex`, `cod`, `r6` or `fn`                          |
    | `sens`        | decimal number         | the sensitivity in that game, for example `1.25`                         |
    | `dpi`         | whole number           | the mouse DPI                                                            |
    | `target_dpi`  | whole number, optional | a new DPI to convert to (the **Převést i na jiné DPI** switch), or empty |
    | `created_at`  | date                   |                                                                          |
    | `updated_at`  | date                   |                                                                          |

4. The models `Crosshair` and `SensitivitySetup` (the "M" of MVC). Each lists the columns a form may fill (`#[Fillable]`), how values are converted (`settings` JSON ↔ PHP array, `sens` → decimal number) and `user()`, the user who owns it. `User` got the other side: `crosshairs()` and `sensitivitySetups()`.
5. Factories make test data that looks like what the pages save: a CS2 crosshair with the page's default values by default, `->valorant()` for the Valorant sample code, `->withTargetDpi()` for a setup with a new DPI.
6. `DatabaseSeeder` gives the test user `test@example.com` two crosshairs and a sensitivity setup.
7. `tests/Feature/SavedItemsTest.php`: a user sees only their own saved items, the JSON settings and decimal sensitivity come back unchanged, and deleting an account in the settings also deletes everything it saved (NFR-06).

**How it works**

Why the crosshair values are one JSON column instead of a column per value: every game has different values. CS2 has 12, Valorant 23 with names like `0l` (inner lines length), the custom editor 21. Separate columns would mean dozens of columns, most of them empty in every row, and a migration for every new game. NFR-07 asks that adding a game changes nothing in the other games. With JSON, a new game only needs its own class (step 6). The share code is kept next to the values, so the crosshair can be shared again as a code (FR-14).

Why there is no separate on/off column for the new DPI: an empty `target_dpi` already means "keep the same DPI".

How deleting an account removes its data: `user_id` is a foreign key with `cascadeOnDelete()`. When the starter kit deletes a row from `users`, the database itself deletes that user's rows in `crosshairs` and `sensitivity_setups`. SQLite checks foreign keys only when it is told to, which Laravel does by default (`foreign_key_constraints` in `config/database.php`).

In code, one user's items are read through the relation:

```php
$user->crosshairs()->latest()->get();       // their crosshairs, newest first
$crosshair->settings['color'];              // "#00ffff", already a PHP array
$crosshair->user->email;                    // who saved it
```

Locally the database is the SQLite file `database/database.sqlite`. The requirements ask for MySQL or PostgreSQL in production (NFR-10). The migrations use only column types both have, so production only changes `DB_CONNECTION` and the `DB_…` values in `.env`.

Server-side checking of the values and codes is part of step 6, together with the PHP version of the code parsers (NFR-05, NFR-07).

**Check it**

```bash
php artisan migrate
php artisan test --filter=SavedItemsTest
```

`php artisan migrate` adds the two tables and keeps existing accounts. To see the seeded data, `php artisan migrate:fresh --seed` rebuilds the database (it deletes all local accounts) and creates `test@example.com` with the password `password`.

`php artisan test` passes 39 tests. PHPStan (`vendor/bin/phpstan analyse --memory-limit=1G`) finds no errors.

### Step 5: Accounts in Czech

**Goal:** a simple registration and login (an assignment rule), in Czech, with all texts in Laravel's language files so English can be added later (NFR-08 in the requirements).

Done before step 4, see [Roadmap](#roadmap).

**What was done**

1. Kept only email and password accounts. The requirements ask for nothing more (FR-11), and say the app stores only the email and the password hash (NFR-06). Removed from the starter kit:
    - **passkeys** and **two-factor login**: the features in `config/fortify.php`, their migrations, the traits on `User`, the rate limiters in `FortifyServiceProvider`, their pages, components and tests;
    - **email verification**: a new account works right away, without confirming an email first. The `verified` middleware is gone from the routes.

    What stays: register, log in, log out, forgotten password (the email goes to `storage/logs/laravel.log` locally), edit profile, change password, delete account with all its data (NFR-06).

2. Removed the starter kit's layout variants that the app does not use (`app-header-layout`, `auth-card-layout`, `auth-split-layout`), so there is nothing left untranslated.
3. Set the language to Czech: `APP_LOCALE=cs` in `.env` and `.env.example`.
4. Added the language files:
    - `lang/cs/validation.php`: Czech messages for every validation rule, including the password rules, and Czech field names (`email` → e-mail).
    - `lang/cs/auth.php`: wrong password, too many login attempts.
    - `lang/cs/passwords.php`: forgotten password messages.
    - `lang/cs.json`: every text of the account pages, plus the password reset email.
    - `lang/en/` holds Laravel's English originals (published with `php artisan lang:publish`) for comparison.
5. Added `t()` for React pages (`hooks/use-translations.ts`) and changed every text on the account pages to go through it, for example `{t('Log in')}`.
6. After logging in, the sidebar has links back to both tools, and the dashboard page (**Můj účet**) greets the user and links to the tools. The links to the Laravel documentation are gone.
7. Tests:
    - removed the tests of the removed features (email verification, two-factor login, password confirmation before the security page);
    - added `TranslationsTest` (pages get the Czech texts), Czech error messages in `RegistrationTest` and `AuthenticationTest`, and a test that an account without a verified email can use everything.

**How it works**

Texts are keyed by their English version, the way Laravel's `__()` works:

1. PHP code writes `__('Profile updated.')`. Laravel looks up `"Profile updated."` in `lang/cs.json` and returns `Profil byl uložen.`. Validation messages come from `lang/cs/validation.php` the same way, so the error under a form field arrives from the server already in Czech.
2. `HandleInertiaRequests::shareOnce()` sends the whole `lang/cs.json` to the browser with the first page. "Once" means Inertia keeps it and does not send it again on every click.
3. A React page calls `const t = useTranslations();` and writes `t('Log in')`. `t()` finds `Přihlásit se` in those texts. If a text is missing, it shows the English key, so the page never breaks.
4. Placeholders use Laravel's syntax in both places: `t('Hello, :name', { name: 'Petr' })` → `Ahoj, Petr`.

Adding English later means: create `lang/en.json` (it can stay empty, the keys are already English) and switch `APP_LOCALE`.

The two tool pages still have their Czech texts written directly in the components, as in the original. Moving them into the language files is a possible later step.

**Check it**

```bash
php artisan migrate:fresh
composer run dev
```

`migrate:fresh` is needed once, because the two-factor and passkey tables are gone. It deletes all local accounts. After changing `.env`, restart `composer run dev`, because the running server keeps the old settings.

- **Registrace** in the tool header opens the Czech registration form. Submit it with an existing email to see the Czech error.
- After registering, you land on **Můj účet**, and the sidebar leads back to the tools.
- **Nastavení** in the user menu: profile, password and appearance, all in Czech.

`php artisan test` passes 35 tests, `npm test` passes 18. `npm run check`, `npm run types:check` and `npm run build` pass.

### Step 6: Saving crosshairs

**Goal:** a logged-in user saves a crosshair under their own name, opens it later, changes it, renames it or deletes it (FR-12). The server checks every saved crosshair again, including its share code (NFR-05), with PHP classes for the games (NFR-07).

**What was done**

1. **The games in PHP** (`app/Crosshair/`). Until now the code parsers existed only in TypeScript, so the server could not check a code. Each game is now a PHP class with the shared interface `Game`:

    | Method        | What it does                                                                   |
    | ------------- | ------------------------------------------------------------------------------ |
    | `id()`        | `cs2`, `val`, `ow` or `custom`, the same ids as in TypeScript and the database |
    | `defaults()`  | the values a new crosshair starts with                                         |
    | `rules()`     | Laravel validation rules for each value                                        |
    | `hasCode()`   | whether the game has a share code                                              |
    | `parseCode()` | reads a share code into values, or throws `CodeException`                      |

    `Games` lists the four classes (`Cs2`, `Valorant`, `Overwatch`, `Custom`). Adding a game means a new class and one line in that list; the other games stay untouched.

    `Cs2ShareCode` turns CS2 code text into bytes and back. The code is a 256-bit number written in base 57, which does not fit into a PHP integer (64 bits), so it is kept as an array of bytes and multiplied by 57 one byte at a time. No extra PHP extension is needed.

    `Numbers` rounds exactly like JavaScript, so both parsers give the same result: JavaScript's `Math.round(-2.5)` is −2, PHP's `round(-2.5)` is −3.

2. **Unit tests for the parsers** (`tests/Unit/Crosshair/`, plain PHPUnit without Laravel). The first tests use the same codes and the same expected values as the TypeScript tests in `codes.test.ts`, which shows both parsers read a code the same way. More tests build codes byte by byte (with `Cs2ShareCode::encode()`) to cover what the TypeScript tests skip: the transitional codes (versions 3 and 4), unknown versions, an old code with its own color, a code whose number is too big, and Valorant codes with missing or unreadable values.
3. **Checking on the server** (`app/Http/Requests/StoreCrosshairRequest.php`). A saved crosshair is checked with the rules of its game: `settings.thickness` with the rule from `Cs2::rules()`, and so on. The share code must be readable by the game's parser (`app/Rules/ShareCode.php`); its error message is the parser's own, in Czech. Games without a code (Overwatch 2, the custom editor) may not send one. Values the game does not know are dropped, and numbers sent as text are stored as numbers.

    The limits are those of the codes, not of the sliders. A new CS2 code stores the length in a whole byte (up to 255), and an old code converted to pixels can be longer still, while the slider stops at 60. With the slider limits, a real code from the game could not be saved.

4. **Controller, policy and routes.** `SavedCrosshairController` has five actions, all for logged-in users only:

    | Address                        | Action    | What it does                                       |
    | ------------------------------ | --------- | -------------------------------------------------- |
    | `GET /moje-crosshairy`         | `index`   | the "Moje crosshairy" page, the last changed first |
    | `POST /moje-crosshairy`        | `store`   | saves the crosshair from the crosshair page        |
    | `GET /moje-crosshairy/{id}`    | `show`    | opens a saved crosshair in the crosshair page      |
    | `PATCH /moje-crosshairy/{id}`  | `update`  | renames it, or saves new values over it            |
    | `DELETE /moje-crosshairy/{id}` | `destroy` | deletes it                                         |

    `CrosshairPolicy` allows opening, changing and deleting only to the owner; anyone else gets 403. Saving, changing and deleting are limited to 60 requests a minute per user (`throttle:60,1`, NFR-05).

5. **"Moje crosshairy" page** (`pages/crosshairs/index.tsx`), in the account sidebar. Each crosshair has a small picture drawn by the same code as the preview (`crosshair-thumbnail.tsx`), its game and date, and **Otevřít**, **Přejmenovat** and **Smazat**. Deleting asks once more.
6. **Panel 4 · Uložit** on the crosshair page (`components/bridge/save-panel.tsx`). Logged in: a name and **Uložit do účtu**. After saving, the address changes to the saved crosshair and the panel offers **Uložit změny** and **Uložit jako nový**. Guests see links to log in or register; the tool works for them as before, without saving anything to the server (NFR-06).
7. All new texts are in `lang/cs.json`, including the parser errors (NFR-08). The dashboard no longer says saving is coming soon.
8. Tests: `tests/Feature/SavedCrosshairsTest.php` (17 tests: saving each game, wrong codes and values, renaming, opening, deleting, owner only, the request limit) and `state.test.ts` for opening a saved crosshair in the page.

**How it works**

Saving:

1. The panel sends the name, the game, the game's values and the share code (only if it can be read) with `router.post()`.
2. `StoreCrosshairRequest::rules()` looks up the game class by the `game` value, then adds its rules for each value and the `ShareCode` rule for the code. If anything fails, Laravel sends the errors back and the panel shows them, already in Czech.
3. `store()` creates the row through `$request->user()->crosshairs()`, so `user_id` is always the logged-in user, never a value from the browser. Then it redirects to `/moje-crosshairy/{id}` with the toast "Crosshair je uložený."

Opening:

1. `show()` checks the policy and renders the same `crosshair` page as the home page, with one more prop, `saved`.
2. The page sees a `saved` it has not opened yet and puts its game, values and code into the page state (`openSaved()` in `lib/crosshair/state.ts`). The state is still kept in `localStorage`, so the tool behaves the same as before; the saved crosshair only fills it.

The live preview and the PNG export stay in the browser (TypeScript). The PHP classes only check what is saved, so the pixel model from `models.ts` was not ported to PHP: nothing on the server draws a crosshair.

**Check it**

```bash
composer run dev
```

- As a guest, panel **4 · Uložit** on http://localhost:8000 links to log in and register.
- Log in, type a name and click **Uložit do účtu**. The address changes to `/moje-crosshairy/1` and a toast confirms it.
- Clear the name and click **Uložit změny**: the panel shows "Pole název crosshairu je povinné."
- **Moje crosshairy** in the sidebar lists the crosshair with its picture. **Přejmenovat** and **Smazat** work in place, **Otevřít** loads it back into the tool.

`php artisan test` passes 85 tests, 29 of them for the parsers. `npm test` passes 21. PHPStan, `npm run check`, `npm run types:check` and `npm run build` pass.

The parser tests try every branch of the parsers on purpose, but the coverage (NFR-07 asks for 90 %) has not been measured yet. PHP on this machine has no coverage driver (Xdebug or PCOV).

### Step 7: Saving sensitivity setups

**Goal:** a logged-in user saves their mouse sensitivity (game, sensitivity, DPI and an optional new DPI) under a name, and opens, changes, renames or deletes it later. It works the same way as saving crosshairs in step 6.

**What was done**

1. `SavedSensitivityController` with the same five actions as for crosshairs, at `/moje-citlivosti`:

    | Address                        | Action    | What it does                                       |
    | ------------------------------ | --------- | -------------------------------------------------- |
    | `GET /moje-citlivosti`         | `index`   | the "Moje citlivosti" page, the last changed first |
    | `POST /moje-citlivosti`        | `store`   | saves the setup from the sensitivity page          |
    | `GET /moje-citlivosti/{id}`    | `show`    | opens a saved setup in the sensitivity page        |
    | `PATCH /moje-citlivosti/{id}`  | `update`  | renames it, or saves new values over it            |
    | `DELETE /moje-citlivosti/{id}` | `destroy` | deletes it                                         |

    Saving, changing and deleting are limited to 60 requests a minute, like crosshairs.

2. `StoreSensitivitySetupRequest` checks the values with the same limits as the page's fields: a game from `SensitivitySetup::GAMES` (the ids of `SENS_ORDER` in `sens.ts`), sensitivity 0.001–1000, DPI and new DPI 50–32000. `UpdateSensitivitySetupRequest` renames when it gets only a name.
3. `SensitivitySetupPolicy`: only the owner opens, changes or deletes a setup.
4. **Panel 3 · Uložit** on the sensitivity page, under the input panel. The panel from step 6 became one component for both tools (`components/bridge/save-panel.tsx`); each page gives it its texts, its addresses and the values to send.
5. **"Moje citlivosti" page** (`pages/sensitivity-setups/index.tsx`), in the account sidebar. Each row shows the game, the sensitivity and DPI, the distance per 360° turn and the new DPI if there is one. The rows of both "Moje …" pages are now one component (`components/saved-item-row.tsx`) with **Otevřít**, **Přejmenovat** and **Smazat**.
6. `openSavedSens()` and `sensToSave()` in `lib/sensitivity/state.ts` move values between the page state and the saved setup. The page keeps "Převést i na jiné DPI" as an on/off switch with a value; the database has only `target_dpi`, empty when the switch is off (see step 4).
7. The dashboard now points to both lists. New texts are in `lang/cs.json`.
8. Tests: `tests/Feature/SavedSensitivitySetupsTest.php` (11 tests) and three more in `sens.test.ts`.

**How it works**

The same as saving a crosshair (see [step 6](#step-6-saving-crosshairs)): the panel sends the values, the Form Request checks them, `store()` creates the row through `$request->user()->sensitivitySetups()` and redirects to `/moje-citlivosti/{id}`, where the page puts the saved values into its state once.

One detail: saving changes with the new DPI switched off sends `target_dpi` as empty, and `update()` stores it as empty even if the request leaves it out, so an old new-DPI value does not stay behind.

**Check it**

```bash
composer run dev
```

- Log in, open **Citlivost**, type a name in **3 · Uložit** and click **Uložit do účtu**. The address changes to `/moje-citlivosti/1`.
- **Moje citlivosti** in the sidebar lists it, for example "CS2 · 1,5 při 800 DPI · 34,6 cm na 360°".
- **Otevřít** loads it back into the tool, with the new DPI switched on if it was saved with one.

`php artisan test` passes 96 tests, `npm test` passes 24. PHPStan, `npm run check`, `npm run types:check` and `npm run build` pass.

## Project structure

Only the parts specific to Crosshair Bridge are listed. Everything else is the standard Laravel layout.

```
README.md                         this file: setup, roadmap and step log
app/Http/Controllers/
├── CrosshairController.php       / → page crosshair
└── SensitivityController.php     /citlivost → page sensitivity
routes/web.php                    addresses of the pages
resources/css/app.css             starter kit theme + Crosshair Bridge colors (cb-…) and preview scenes
resources/js/pages/
├── crosshair.tsx                 crosshair converter page
└── sensitivity.tsx               sensitivity converter page
resources/js/layouts/tool-layout.tsx  page frame of both tools
resources/js/hooks/use-persistent-state.ts  state saved in localStorage
resources/js/components/bridge/   the original app's components
├── tool-header.tsx               heading, tool switch, login/register links
├── ui.tsx                        Panel, Button, Chip, Mono
├── fields/                       range, number, toggle, select and color inputs
├── game-picker.tsx               source game buttons
├── code-input.tsx                share code box
├── params-panel.tsx              form built from the game's field list
├── preview.tsx                   preview on a trainer-like background
├── export-panel.tsx              resolution and PNG downloads
├── how-to.tsx                    install steps for Kovaak's and Aim Lab
└── game-support.tsx              which games have a share code
tests/Feature/ToolPagesTest.php   both pages open for guests and users
app/Models/
├── Crosshair.php                 a saved crosshair: game, settings JSON, share code
└── SensitivitySetup.php          a saved sensitivity: game, sens, DPI, new DPI
database/migrations/…_create_crosshairs_table.php, …_create_sensitivity_setups_table.php
database/factories/               test data for users, crosshairs and setups
database/seeders/DatabaseSeeder.php  test user with sample saved items
tests/Feature/SavedItemsTest.php  saved items belong to one user, deleted with the account
app/Crosshair/                    the games in PHP, for checking saved crosshairs
├── Game.php                      shared interface: id, defaults, rules, code parser
├── Games.php                     list of the games
├── Games/                        Cs2, Valorant, Overwatch, Custom
├── Cs2ShareCode.php              CS2 code text ↔ bytes (base 57)
├── Numbers.php                   rounding like JavaScript
└── CodeException.php             unreadable code, message translated in lang/cs.json
app/Http/Controllers/SavedCrosshairController.php  /moje-crosshairy: list, save, open, change, delete
app/Http/Requests/StoreCrosshairRequest.php, UpdateCrosshairRequest.php  checks a crosshair with its game's rules
app/Rules/ShareCode.php           the code must be readable by the game
app/Policies/CrosshairPolicy.php  only the owner opens, changes or deletes
resources/js/pages/crosshairs/index.tsx  the Moje crosshairy page
resources/js/components/bridge/save-panel.tsx  the Uložit panel of both tools
resources/js/components/saved-item-row.tsx  one row of a Moje … list: open, rename, delete
app/Http/Controllers/SavedSensitivityController.php  /moje-citlivosti: list, save, open, change, delete
app/Http/Requests/StoreSensitivitySetupRequest.php, UpdateSensitivitySetupRequest.php  checks a sensitivity setup
app/Policies/SensitivitySetupPolicy.php  only the owner opens, changes or deletes
resources/js/pages/sensitivity-setups/index.tsx  the Moje citlivosti page
tests/Feature/SavedSensitivitySetupsTest.php  saving setups, checking, owner only, request limit
resources/js/components/bridge/crosshair-thumbnail.tsx  small picture of a saved crosshair
tests/Unit/Crosshair/             PHP parser tests, the same codes as codes.test.ts
tests/Feature/SavedCrosshairsTest.php  saving, checking, owner only, request limit
lang/
├── cs.json                       Czech texts of the account pages and emails, keyed by English
└── cs/                           Czech validation, login and password reset messages
app/Http/Middleware/HandleInertiaRequests.php  sends the texts of the current language to React
resources/js/hooks/use-translations.ts  t() for React pages, like Laravel's __()
tests/Feature/TranslationsTest.php  pages get the texts of the current language
resources/js/lib/
├── crosshair/                    crosshair converter logic, no React
│   ├── types.ts                  CrosshairModel and per-game value types
│   ├── defaults.ts               default values and sample codes
│   ├── cs2-code.ts               CS2 share code decoding (CS…, legacy CSGO-…)
│   ├── valorant-code.ts          Valorant profile code parsing
│   ├── models.ts                 game values → pixel model, and back to the custom editor
│   ├── geometry.ts               layout on whole pixels
│   ├── render.ts                 canvas drawing, PNG export, file download
│   ├── utils.ts                  rounding, colors, formatting
│   ├── state.ts                  tool state, loading codes, repairing saved state
│   ├── games/
│   │   ├── types.ts              GameDef and FieldDef: how a game and its form are described
│   │   └── index.ts              CS2, Valorant, Overwatch 2 and custom editor; resolutions
│   ├── codes.test.ts             tests for parsers, models and layout
│   └── state.test.ts             tests for opening a saved crosshair and the code to save
└── sensitivity/                  sensitivity converter logic
    ├── sens.ts                   yaw per game, conversion, cm/360
    ├── state.ts                  tool state and repair of saved state
    └── sens.test.ts              tests for conversion and saved state
```
