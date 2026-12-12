# Stokku

Mobile-first web app for raw material stock in food businesses with **one central warehouse and many branches**.
It records goods in from suppliers, branch requests, approvals, shipments, damaged goods, stock counts, and daily
sales, then uses menu recipes to catch differences, cheating, and waste as early as possible. It can be installed on
a phone (PWA), and the interface is available in English and Bahasa Indonesia.

| | |
|---|---|
| ![Main Admin dashboard](docs/tangkapan/dasbor-admin-utama.png) | ![Stock at all locations](docs/tangkapan/stok-semua-lokasi.png) |

| Sign in | Branch dashboard | Approvals |
|---|---|---|
| ![Sign-in page](docs/tangkapan/login.png) | ![Branch dashboard](docs/tangkapan/dasbor-cabang-hp.png) | ![Approvals](docs/tangkapan/persetujuan-hp.png) |

## Table of contents

1. [Features](#features)
2. [User roles](#user-roles)
3. [How goods move](#how-goods-move)
4. [Tech stack](#tech-stack)
5. [Requirements](#requirements)
6. [Check what is installed](#check-what-is-installed)
7. [Install on Windows with XAMPP](#install-on-windows-with-xampp)
8. [Install on macOS or Linux](#install-on-macos-or-linux)
9. [Open the app from a phone on the same WiFi](#open-the-app-from-a-phone-on-the-same-wifi)
10. [Filling in data the first time](#filling-in-data-the-first-time)
11. [Languages](#languages)
12. [Scheduled tasks and daily email](#scheduled-tasks-and-daily-email)
13. [Auto refresh, install on phone, and phone notifications](#auto-refresh-install-on-phone-and-phone-notifications)
14. [Resetting data and starting a new period](#resetting-data-and-starting-a-new-period)
15. [Common commands](#common-commands)
16. [Deploy to a server](#deploy-to-a-server)
17. [Folder structure](#folder-structure)
18. [Troubleshooting](#troubleshooting)
19. [Important rules](#important-rules)
20. [Author](#author)

## Features

- **Three roles** with their own menus and access: Main Admin, Central Admin (warehouse), and Branch Admin. Access for
  Central and Branch Admins is set per menu, and some Main Admin menus can be shared with Central Admins.
- **Full goods flow**: goods in from suppliers, approval, shipment to branches, blind receiving (the branch counts the
  goods without seeing the shipped amount), and daily sales that take stock based on recipes.
- **Branch-to-branch shipments and returns** to the Central Warehouse, with delivery notes.
- **Automatic requests** for branch materials below minimum stock, and **auto reject** after the approval deadline.
- **Approvals** per document, with a "Normal" mark so normal documents can be approved together.
- **Stock counts** with stock locked while counting; differences are judged against each material's tolerance.
  Count sheets can be downloaded, and results can be imported from Excel.
- **Stock estimate** while recording sales: what is left of each material is calculated from recipes before saving.
- **Closed days** for branches, so a closed day is not reminded as "sales not recorded".
- **Early warnings** and **stock lights** (Out, Low, OK) per location and per category.
- **Universal Excel import**: columns are recognized from many synonyms, typos are asked back ("Did you mean ...?"),
  smart amounts (`2x10 kg`, `500 gram`), and a preview before saving. Ready-to-fill templates for every data type,
  plus **Bulk Import** for all starting data in one file.
- **Excel and PDF export**: reports (stock, sales, categories, differences, damaged goods), transaction lists per
  period, daily stock history, transaction documents, delivery notes, and count sheets.
- **Daily email report at 23.59** per account: choose the contents by role, up to 10 recipients, summary in the email
  body and details in an Excel attachment. Reports that failed are sent again at 00.10.
- **Notifications** in the app bell, and **phone notifications** (Web Push) that each user turns on in Account.
- **Dashboard and charts** for stock movement, stock condition, and sales.
- **Auto refresh** without WebSocket (works on shared hosting) and a **PWA** that can be installed on phones.
- **Two languages**: English and Bahasa Indonesia, switchable on every page. See [Languages](#languages).
- **Profile photo** per account; without a photo the name initials are shown.
- **Move the Central Warehouse** in one step: stock, Central Admins, and minimum stock move together.
- **Settings** for rule numbers, business identity (name and logo), feature switches, access per role, book periods
  (close the books with an Excel archive and a database backup), and a change log.
- **Help** inside the app, with steps for each role.

## User roles

| Role | Main tasks |
|---|---|
| Main Admin | Master data, approvals, shipments, stock at all locations, early warnings, reports and exports, Settings (rule numbers, business identity, features, accounts on/off, access per role, book periods) |
| Central Admin | Goods in from suppliers, shipments to branches, receiving branch returns, damaged goods, warehouse stock counts, plus any Main Admin menus shared with this role |
| Branch Admin | Daily sales, receiving goods (blind count), requests, sending goods to another branch or back to the warehouse, damaged goods, branch stock counts, closed days |

## How goods move

```
Supplier --goods in--> Central Warehouse --shipment--> Branch --daily sales--> kitchen usage
            | (approved by Main Admin)  | (warehouse stock   | (blind count,
            v                           v  goes out at once)  v  branch stock goes in)
       warehouse stock +           branch request         damaged goods / stock count
                                   (approved by Main      (approved by Main Admin)
                                    Admin, created
                                    automatically when
                                    below minimum)

Branch --send goods--> another branch or the Central Warehouse (return), received with a blind count
```

## Tech stack

- **Laravel 12**, PHP 8.2+, MySQL or MariaDB
- Blade, **Tailwind CSS v4**, Vite 7, plain JavaScript (no framework)
- **PhpSpreadsheet** for Excel; the PDF writer and Web Push (VAPID) are written in-house, no extra packages
- Laravel JSON translations (`lang/en.json`) for English, with Indonesian as the source text
- PHPUnit: 587 automated tests in `tests/Feature`

## Requirements

| Software | Version | Notes |
|---|---|---|
| PHP | **8.2 or newer** | XAMPP 8.2 is enough |
| PHP extensions | `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`, `xml`, `ctype`, `bcmath`, `curl` | `zip` and `gd` are needed for Excel and photos |
| PHP extensions (tests only) | `pdo_sqlite`, `sqlite3` | Tests run on an in-memory SQLite database |
| Composer | **2.x** | Installs the PHP packages |
| Database | MySQL 8 or MariaDB 10.4+ | XAMPP ships MariaDB |
| Node.js | **20.19+ or 22.12+** (LTS) | Needed by Vite 7 to build the CSS and JavaScript |
| npm | Comes with Node.js | |
| Git | Any recent version | To clone the repository |

The server only needs PHP and the database. Node.js and Composer are used on the laptop when building the release
package.

## Check what is installed

Open a terminal (on Windows: **Command Prompt** or **PowerShell**) and run:

```bash
php -v              # PHP version, must be 8.2 or newer
php -m              # list of active PHP extensions, look for zip, gd, pdo_mysql, pdo_sqlite
composer -V         # Composer version, must be 2.x
node -v             # Node.js version, must be 20.19+ or 22.12+
npm -v              # npm version
git --version       # Git version
mysql --version     # database version (on XAMPP: C:\xampp\mysql\bin\mysql --version)
```

If `php` is not found on Windows, add `C:\xampp\php` to the **Path** environment variable, then open a new terminal.

## Install on Windows with XAMPP

These steps start from a laptop with nothing installed and end at the sign-in page.

1. **Install XAMPP** with PHP 8.2 or newer from [apachefriends.org](https://www.apachefriends.org/). Use the default
   folder `C:\xampp`.
2. **Install Composer** from [getcomposer.org](https://getcomposer.org/download/). When the installer asks for PHP,
   choose `C:\xampp\php\php.exe`.
3. **Install Node.js LTS** from [nodejs.org](https://nodejs.org/) and **Git** from [git-scm.com](https://git-scm.com/).
4. **Turn on the PHP extensions.** Open `C:\xampp\php\php.ini` in a text editor, find these lines, and remove the `;`
   at the start of each one:

   ```ini
   extension=gd
   extension=zip
   extension=pdo_sqlite
   extension=sqlite3
   ```

   Save the file. Run `php -m` again and check that `gd`, `zip`, `pdo_sqlite`, and `sqlite3` are listed.
5. **Start XAMPP.** Open XAMPP Control Panel and press **Start** for **Apache** and **MySQL**.
6. **Create the database.** Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin), choose **New**, type
   `stokku`, choose collation `utf8mb4_unicode_ci`, and press **Create**.
7. **Get the code.** Open Command Prompt:

   ```cmd
   cd C:\xampp\htdocs
   git clone https://github.com/evantralala/stokku.git stokku
   cd stokku
   ```


8. **Install the packages:**

   ```cmd
   composer install
   npm install
   ```

9. **Create the settings file and app key:**

   ```cmd
   copy .env.example .env
   php artisan key:generate
   ```

10. **Edit `.env`** in a text editor. Check the database lines (XAMPP uses user `root` with an empty password), then
    fill in the first Main Admin account with your own values:

    ```env
    DB_DATABASE=stokku
    DB_USERNAME=root
    DB_PASSWORD=

    ADMIN_UTAMA_NAMA="Your Name"
    ADMIN_UTAMA_USERNAME=admin
    ADMIN_UTAMA_PASSWORD=at-least-8-characters
    ```

11. **Create the tables and starting data:**

    ```cmd
    php artisan migrate --seed
    ```

    The seeder only creates the Main Admin account and the default settings. Everything else is filled in through
    the app or the Excel templates.
12. **Build the CSS and JavaScript:**

    ```cmd
    npm run build
    ```

13. **Run the tests** (optional, about 2 to 5 minutes):

    ```cmd
    php artisan test
    ```

    All 587 tests should pass.
14. **Start the app:**

    ```cmd
    php artisan serve
    ```

15. Open [http://localhost:8000](http://localhost:8000) and sign in with `ADMIN_UTAMA_USERNAME` and
    `ADMIN_UTAMA_PASSWORD` from `.env`. Change the password right away in **Account**.

While developing, run three terminals in the project folder: `php artisan serve`, `npm run dev` (reloads CSS and
JavaScript as you edit), and `php artisan schedule:work` (runs the scheduled tasks).

About the Main Admin account: if `ADMIN_UTAMA_NAMA` is empty the name "Admin Utama" is used, if
`ADMIN_UTAMA_USERNAME` is empty `admin` is used, and if `ADMIN_UTAMA_PASSWORD` is empty or shorter than 8 characters
the seeder creates a random password and shows it once in the terminal. `php artisan db:seed` is safe to run again:
existing accounts are not changed, and if no active Main Admin exists the account from `.env` is created or restored.

You can also fill the database by importing `database_stok.sql` in phpMyAdmin. When the sign-in page is opened and no
Main Admin exists yet, the account is created from `.env` (as long as `ADMIN_UTAMA_PASSWORD` has at least 8 characters).

## Install on macOS or Linux

1. Install PHP 8.2+, Composer, MySQL or MariaDB, Node.js LTS, and Git.
   - **macOS** (Homebrew): `brew install php composer mysql node git`, then `brew services start mysql`.
   - **Ubuntu / Debian**: `sudo apt install php8.2 php8.2-{mysql,mbstring,xml,zip,gd,curl,bcmath,sqlite3} composer mysql-server git`,
     and Node.js LTS from [nodejs.org](https://nodejs.org/) or `nvm`.
2. Create the database:

   ```bash
   mysql -u root -p -e "CREATE DATABASE stokku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

3. Get the code and install:

   ```bash
   git clone https://github.com/evantralala/stokku.git stokku
   cd stokku
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

4. Edit `.env` (`DB_*` and `ADMIN_UTAMA_*`, same as step 10 above), then:

   ```bash
   php artisan migrate --seed
   npm run build
   php artisan test
   php artisan serve
   ```

5. Open [http://localhost:8000](http://localhost:8000) and sign in.

## Open the app from a phone on the same WiFi

1. Find the laptop IP address: on Windows run `ipconfig` and look for **IPv4 Address** (for example `192.168.1.10`);
   on macOS or Linux run `ipconfig getifaddr en0` or `hostname -I`.
2. Start the server so other devices can reach it:

   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. On the phone (connected to the same WiFi), open `http://192.168.1.10:8000`.
4. If it does not open, allow `php.exe` in **Windows Defender Firewall** for Private networks.

Installing as a phone app (PWA) and phone notifications need HTTPS, so they only work on the server, not over the
local network.

## Filling in data the first time

Sign in as Main Admin and fill in this order:

1. **Locations**: one Central Warehouse and all branches.
2. **Material categories** and **Units**, then **Raw materials** (base unit, purchase unit, contents, tolerance).
3. **Minimum stock** per location.
4. **Menu categories**, then **Menus & recipes**.
5. **Users**: Central Admins and Branch Admins.
6. **Settings**: approval deadline, automatic request time, low stock threshold.
7. Opening stock per location through **Stock > Update via Excel**, or through **Goods In** for the Central Warehouse
   and **Stock Count** for branches that are already running.

**Bulk Import** on the dashboard fills locations, units, materials, menus, recipes, minimum stock, and stock from one
Excel file. Excel templates and their column names stay in Indonesian in both languages.

### Sample data

The [`paket-data-awal/`](paket-data-awal) folder holds data for a made-up food business: 3 locations (Central
Warehouse, Cabang Jati, Cabang Kenanga), 22 materials, 8 menus with recipes, minimum stock, opening stock, and one day
of sales for two branches. The files are in Indonesian, like all Excel templates.

Fastest way: sign in as Main Admin, open **Dashboard > Bulk Import**, choose **Replace**, upload
`00-data-awal-sekaligus.xlsx` (or `00-data-awal-satu-lembar.xlsx`), check the preview, then **Save**. Branch Admin
accounts and daily sales (`11-...` and `12-...`) are filled in afterwards. Full steps, and how to import file by file,
are in [`00-BACA-DULU.txt`](paket-data-awal/00-BACA-DULU.txt) (Indonesian).

## Languages

The interface is available in **English** and **Bahasa Indonesia**.

- **Default language: English.** Change it with `BAHASA_BAWAAN=id` in `.env` (values: `en` or `id`), then run
  `php artisan optimize:clear`.
- **Switching:** every page, including the sign-in page, has an **ID / EN** switch in the top bar. The choice is kept
  in a cookie for one year (route `/bahasa/{id|en}`).
- **What is translated:** buttons, labels, placeholders, page titles, success and error messages, validation messages,
  confirmation dialogs, JavaScript texts, error pages, the offline page, the in-app help, the daily email, and
  notifications. English plurals follow the number ("1 item", "3 items").
- **What is not translated:** data typed by users (names of materials, menus, locations, notes), Excel templates and
  exported Excel files, printed PDF documents, and words that must be typed to confirm (for example `KOSONGKAN`).
  Numbers keep the Indonesian format (`1.000,5`) in both languages.
- **Scheduled email and phone notifications** use the default language, because the server does not know each
  person's choice.
- **Notifications and change-log entries** are stored as a translation key plus values, so each reader sees them in
  their own language. Entries saved before this feature existed stay in Indonesian.

How it works for developers:

- Indonesian text is the source and the translation key: `__('Simpan')`. English lives in `lang/en.json`.
- Use placeholders, never glued fragments: `__('Kiriman :nomor tercatat.', ['nomor' => $nomor])`.
- Plurals in `lang/en.json` use `[[n|item|items]]`, where `n` is the placeholder that holds the number.
- Words with different meanings in different places use a context key: `Bahasa::konteks('Masuk', 'login')` reads
  `"Masuk@login"` from `lang/en.json`.
- Texts in JavaScript use `t('...')` from `resources/js/bahasa.js`; the keys are listed in `App\Support\Bahasa::KUNCI_JS`.
- Stored texts (notifications, change log) use `App\Support\Kalimat::buat('...', [...])`.
- `tests/Feature/BahasaTest.php` checks that every key used in the code exists in `lang/en.json`, that placeholders
  match, and that the help texts are translated.

## Scheduled tasks and daily email

`php artisan schedule:work` (local) or a cron running `schedule:run` every minute (server) runs automatic requests,
auto reject, and the daily email report. Without it those three do not run; everything else works normally. The
schedule is in `routes/console.php`.

| Command | Schedule | What it does |
|---|---|---|
| `permintaan:buat-otomatis` | every 5 minutes, runs once a day after the time in Settings | Creates requests for branch materials below minimum |
| `persetujuan:tolak-otomatis` | every 5 minutes | Rejects request items that passed the approval deadline |
| `laporan:kirim-harian` | 23.59 | Sends the daily email report set up by each account in Account |
| `laporan:kirim-harian --susulan` | 00.10 | Sends yesterday's reports that were not sent |

To try them without waiting: `php artisan permintaan:buat-otomatis --paksa` or `php artisan laporan:kirim-harian --ulang`.
On Windows, use **Task Scheduler** to run `php C:\xampp\htdocs\stokku\artisan schedule:run` every minute.

Email uses the `MAIL_*` lines in `.env`. The default `MAIL_MAILER=log` only writes emails to `storage/logs`; to really
send them, fill in SMTP as in `.env.production.example`. Each user turns the email on and sets the recipients in
**Account**, and can test it with **Send Now**.

## Auto refresh, install on phone, and phone notifications

- **Auto refresh:** open pages ask `/segar/versi` for a change marker every `JEDA_SEGAR_DETIK` seconds (default 10)
  and reload their content in the background when data changed. Works on ordinary shared hosting. `0` turns it off.
- **Install on phone (PWA):** manifest at `/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, and icons in
  `public/img/ikon`. Needs **HTTPS** (or `localhost`). Data is not stored on the phone; without internet the "No
  internet connection" page is shown.
- **Phone notifications (Web Push):** create the keys once per server with `php artisan push:buat-kunci` (written to
  `VAPID_PUBLIC_KEY` and `VAPID_PRIVATE_KEY` in `.env`; `--ganti` makes new keys and every device must subscribe
  again). Fill `VAPID_SUBJECT` with the administrator's email or site address. Each user turns notifications on in
  **Account**. On iPhone the app must be added to the Home Screen first.
- **`PAKSA_HTTPS=true`** redirects `http://` to `https://`. Turn it on only when the site has SSL.

## Resetting data and starting a new period

- `php artisan migrate --seed` does **not** delete existing data.
- `php artisan migrate:fresh --seed` rebuilds the whole database (**all data is lost**), deletes uploaded photos, and
  creates the Main Admin from `.env`. There is no reset button in the app.
- **New book period:** **Settings > Period > Start New Period** archives the current period's transactions to Excel and
  a database backup (`.sql.gz` in `storage/app/private/cadangan`), then removes them. Master data, accounts,
  settings, and the change log stay, and the last stock of each location becomes the opening stock.
- **Move the Central Warehouse:** **Locations > Move Central Warehouse**. All stock moves through one shipment that is
  received right away, Central Admins and minimum stock move too, and the old warehouse is deactivated with its
  history kept.

## Common commands

| Command | What it does |
|---|---|
| `php artisan serve` | Starts the local server at http://localhost:8000 |
| `php artisan serve --host=0.0.0.0 --port=8000` | Same, reachable from phones on the same WiFi |
| `npm run dev` | Rebuilds CSS and JavaScript while you edit |
| `npm run build` | Builds CSS and JavaScript for production |
| `php artisan migrate` | Runs new migrations |
| `php artisan migrate:fresh --seed` | Rebuilds all tables (**all data is lost**) and creates the Main Admin |
| `php artisan db:seed` | Creates the Main Admin and default settings if missing |
| `php artisan optimize:clear` | Clears the config, route, and view caches |
| `php artisan optimize` | Caches config, routes, and views (server) |
| `php artisan schedule:work` | Runs the scheduled tasks locally |
| `php artisan push:buat-kunci` | Creates the phone notification (VAPID) keys in `.env` |
| `php artisan test` | Runs the automated tests |
| `php artisan test --filter=BahasaTest` | Runs one test file |

## Deploy to a server

The app runs on ordinary shared hosting without Node.js or Composer on the server. The full guide is in [docs/panduan-hosting.md](docs/panduan-hosting.md) (Indonesian).

First install:

1. On the Windows laptop run `deploy\buat-paket.bat`. It creates `deploy\stokku-rilis.zip` with built assets and production
   `vendor`, so the server needs neither Node.js nor Composer.
2. Extract it to a `stokku/` folder outside `public_html`, copy the contents of `stokku/public/` to
   `public_html/`, replace `public_html/index.php` with `stokku/deploy/public_html/index.php`, and copy
   `stokku/deploy/htaccess-folder-aplikasi` to `stokku/.htaccess`.
3. Create `.env` from `.env.production.example`: `APP_DEBUG=false`, fill in `APP_URL`, `APP_KEY`, `DB_*`, `MAIL_*`,
   and `ADMIN_UTAMA_*`. Set `SESSION_SECURE_COOKIE=true` and `PAKSA_HTTPS=true` only when the site uses https.
4. Fill the database: `php artisan migrate --force` then `php artisan db:seed --force` over SSH, or import
   `database_stok.sql` in phpMyAdmin.
5. With SSH, run `php artisan push:buat-kunci` for phone notifications, then `php artisan optimize`.
6. Add a cron job that runs every minute:
   `/usr/bin/php /home/USER/domains/DOMAIN/stokku/artisan schedule:run >> /dev/null 2>&1`.

Updating an installed server:

1. Build the package again with `deploy\buat-paket.bat` and upload `deploy\stokku-rilis.zip` to the `stokku/` folder.
2. Over SSH, inside `stokku/`:

   ```bash
   php artisan down
   rm -rf public/build
   unzip -o -q stokku-rilis.zip -x 'storage/*' '.env'
   cp -r public/build ../public_html/ && cp public/sw.js ../public_html/sw.js
   php artisan migrate --force
   php artisan optimize
   php artisan up
   rm stokku-rilis.zip
   ```

Photos of materials, menus, and profiles are served by the app, so `storage:link` is not needed. They are stored in
`storage/app/public/`; copy that folder when moving servers. Back up the database with phpMyAdmin (**Export**) or the
hosting backup feature.

## Folder structure

```
app/Services                     business logic: StokService (the only way stock changes), requests,
                                 approvals, shipments, goods in/out, stock counts, sales, monitoring,
                                 early warnings, notifications, push, reports, daily report, book periods
app/Services/Impor               Excel import and export per data type, Bulk Import, column synonym dictionary
app/Http/Controllers/{AdminUtama,Pusat,Cabang}  controllers per role
app/Http/Controllers/Concerns    pages shared by the warehouse and branches (damaged goods, stock counts, stock)
app/Http/Requests                form validation
app/Http/Middleware              language (TerapkanBahasa), role and access checks, HTTPS
app/Models                       Eloquent models (status constants and labels live in the model)
app/Support                      language (Bahasa, Kalimat, Penerjemah), Indonesian number format, document
                                 numbers, periods, smart amounts, PDF writer (DokumenPdf), Web Push keys
app/Console/Commands             artisan commands (see Scheduled tasks)
config/stokku.php                first Main Admin, auto refresh interval, force HTTPS, Web Push keys
config/app.php                   bahasa_bawaan (default language, from BAHASA_BAWAAN)
database/migrations              table structure (shipped migrations are never edited)
database_stok.sql                the same structure as a single SQL file for phpMyAdmin
deploy/                          release package script and server files
docs/                            hosting guide and screenshots
lang/en.json                     English translations (Indonesian text is the key)
lang/en/validation.php           English names for common validation fields
lang/id/validation.php           Indonesian validation messages
public/                          index.php, service worker, offline page, icons, built assets
resources/views                  Blade pages per role; components in resources/views/components
resources/css, resources/js      styles and scripts built with Vite
routes/web.php, routes/console.php  web routes and scheduled tasks
tests/Feature                    automated tests per module
```

## Troubleshooting

| Problem | Fix |
|---|---|
| `php` is not recognized | Add `C:\xampp\php` to the Windows **Path**, then open a new terminal |
| `composer install` says an extension is missing (`ext-zip`, `ext-gd`) | Remove the `;` in front of `extension=zip` / `extension=gd` in `C:\xampp\php\php.ini`, restart the terminal |
| Tests fail with "could not find driver" | Turn on `extension=pdo_sqlite` and `extension=sqlite3` in `php.ini` |
| `SQLSTATE[HY000] [1049] Unknown database` | Create the database `stokku` in phpMyAdmin, or fix `DB_DATABASE` in `.env` |
| `SQLSTATE[HY000] [2002] Connection refused` | Start **MySQL** in XAMPP Control Panel; check `DB_HOST=127.0.0.1` and `DB_PORT=3306` |
| `No application encryption key has been specified` | Run `php artisan key:generate` |
| Page shows no styles, or `Vite manifest not found` | Run `npm run build` (or keep `npm run dev` running) |
| `npm install` or `npm run build` fails | Install Node.js 20.19+ or 22.12+, delete `node_modules`, run `npm install` again |
| Changes in `.env` are ignored | Run `php artisan optimize:clear` |
| Cannot sign in after installing | Use `ADMIN_UTAMA_USERNAME` (not an email) and the password from `.env`; run `php artisan db:seed` if no account exists |
| Forgot a password | Another Main Admin resets it in **Users** with **Reset Password**. Changing `ADMIN_UTAMA_PASSWORD` in `.env` does not change an existing account |
| Phone cannot open `http://IP:8000` | Start with `--host=0.0.0.0`, use the same WiFi, and allow `php.exe` in Windows Firewall |
| "Install app" does not appear on the phone | The site must use HTTPS (not available over the local network) |
| Daily email is not sent | Fill in `MAIL_*` SMTP settings, make sure the cron or `schedule:work` runs, then test with **Send Now** in Account |
| Phone notifications do not arrive | Run `php artisan push:buat-kunci`, fill `VAPID_SUBJECT`, turn on notifications in Account (on iPhone, add to Home Screen first) |
| The app is in the wrong language | Use the **ID / EN** switch in the top bar, or set `BAHASA_BAWAAN` in `.env` and run `php artisan optimize:clear` |
| Excel import says a column is not recognized | Download the template from the same page and keep its column names (they are in Indonesian) |

## Important rules

- Stock only changes through `App\Services\StokService`, inside `DB::transaction()` with `lockForUpdate()`. Every
  change is written to the `stok_mutasi` ledger, which is never edited or deleted; corrections are new entries.
- Business logic lives in `app/Services`, validation in `app/Http/Requests`; controllers stay thin.
- The Central Warehouse is found by `cabang.jenis = 'pusat'`, never by id or code.
- Master data already used in transactions is deactivated, not deleted.
- Branches count shipments without seeing the shipped amount (blind receiving).
- Stock count staff do not see system stock, and the location's stock is locked during the count.
- Recipes have versions by start date; sales copy the recipe that was valid on their date.
- Shipped migrations are never edited; changes go into new migrations that work on MySQL and MariaDB, and
  `database_stok.sql` is updated with them.
- Every user-facing text goes through `__()` (or `t()` in JavaScript) with a matching entry in `lang/en.json`.
- `.env` is never committed.

## Author

Made by **[evantralala](https://github.com/evantralala)** as an internship project, with help from the AI assistant
Claude (Anthropic) for writing code and tests.
