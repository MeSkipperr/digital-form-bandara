# Digital Form Bandara

A web application for digital inspection checklists of airport security equipment (X-Ray, ETD, HHMD, WTMD), built with Laravel 13, Tailwind CSS 4 and Vite.

- **Admins** manage equipment, form templates, checklist tasks and users, and review the inspection history.
- **Officers** (*petugas*) scan the QR code on a device, fill in its checklist, and the result is saved as a PDF report (optionally uploaded to Google Drive).

## Requirements

| Tool | Version | Notes |
| ---- | ------- | ----- |
| PHP | 8.4.1 or newer | Extensions: `mbstring`, `xml`, `dom`, `curl`, `pdo_mysql`. `pdo_sqlite` is needed to run the tests. `gd` is recommended so PDF reports can include non-JPEG images. |
| Composer | 2.x | |
| Node.js | 22.12 or newer | Includes npm. |
| MySQL or MariaDB | MySQL 8 / MariaDB 10.6+ | Required to import the sample data. |

## Installation

Run all commands from the project root.

### 1. Install dependencies

```bash
composer install
```

```bash
npm install
```

### 2. Create the environment file

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

### 3. Configure `.env`

Change these values:

```env
APP_NAME="Digital Form Bandara"
APP_ENV=local
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Makassar

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_form_bandara
DB_USERNAME=root
DB_PASSWORD=your-database-password

SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# Leave empty if you import the sample data
HASH_PASSWORD_KEY=
```

> [!IMPORTANT]
> Keep `SESSION_DRIVER=file` and `QUEUE_CONNECTION=sync`, the defaults in `.env.example`. The project has no `sessions` or `jobs` table, so the `database` driver causes errors.

`HASH_PASSWORD_KEY` is a secret mixed into every password hash. For a real deployment, generate one **before creating any users**:

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Changing it later makes all existing passwords invalid.

### 4. Set up the database

Create the database:

```bash
mysql -u root -p -e "CREATE DATABASE digital_form_bandara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Create the tables:

```bash
php artisan migrate
```

Then choose **one** of the following options.

#### Option A: Import the sample data

```bash
mysql -u root -p digital_form_bandara < database/dummy-data.sql
```

You can also import `database/dummy-data.sql` with phpMyAdmin or any other database client.

> [!WARNING]
> The import **deletes all existing data** in the application tables. Never run it on a production database.

Sample accounts (the password for all of them is `password`):

| Username | Role |
| -------- | ---- |
| `GEDE-001`, `NAND-001`, `RINA-001` | Admin |
| `AGUS-001`, `BAYU-001`, `CITR-001` (and more, see the top of the SQL file) | Officer |

#### Option B: Start empty and create the first admin

Replace the username, name and password with your own:

```bash
php artisan tinker --execute 'App\Models\Pengguna::create(["id" => "ADMIN-001", "nama" => "Administrator", "peran" => "admin", "kata_sandi_hash" => "change-this-password"]);'
```

The password is hashed automatically. Do not use `php artisan db:seed`; the default seeder does not match this application's tables.

### 5. Link storage and build the assets

The storage link makes form images accessible from the browser. PDF reports are private: admins download them from the inspection history.

```bash
php artisan storage:link
```

```bash
npm run build
```

## Running the application

### Development

Start the web server, Vite, the queue listener and the log viewer with one command:

```bash
composer run dev
```

Open <http://localhost:8000> and log in.

If that command does not work on your system (for example on native Windows, which lacks the `pcntl` extension), run these in two separate terminals instead:

```bash
php artisan serve
```

```bash
npm run dev
```

### Daily inspection records

Officers can only fill in a form that has a pending (`tertunda`) inspection record. The following command marks old pending records as missed (`terlewati`) and creates a new pending record for every form assigned to a device:

```bash
php artisan riwayat-pengecekan:generate
```

To run it automatically, start the scheduler in another terminal (`composer run dev` does **not** start it):

```bash
php artisan schedule:work
```

The behaviour depends on `APP_ENV`:

The scheduler runs it daily at 00:00 WITA (`Asia/Makassar`), and only records created before today are marked as missed. Running it again on the same day is safe: it only adds records for forms that do not have one yet, such as a form assigned after midnight. The command writes its log to `storage/logs/`.

To try the daily cycle without waiting, set `RIWAYAT_SIMULASI_HARI=true` together with `APP_ENV=local`. The scheduler then runs every 10 seconds and treats each run as a new day, so **all** earlier pending records are marked as missed. It has no effect outside `local`.

### Access from a phone on the same network

Build the assets and serve on all network interfaces (do not run `npm run dev` at the same time):

```bash
npm run build
```

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Then open `http://<your-computer-ip>:8000` on the phone.

- Browsers only allow the live camera scanner on `localhost` or HTTPS. Over plain HTTP, use the photo option on the scan page instead.
- The scan page loads some libraries from public CDNs, so the phone needs internet access.
- With WSL2, you also need to forward the port from Windows or enable mirrored networking.

## Google Drive upload (optional)

To upload PDF reports to Google Drive, enable the Google Drive API in a Google Cloud project, create an OAuth client, obtain a refresh token with Drive access, and fill in:

```env
GOOGLE_DRIVE_FOLDER_ID=
GOOGLE_DRIVE_CLIENT_ID=
GOOGLE_DRIVE_CLIENT_SECRET=
GOOGLE_DRIVE_REFRESH_TOKEN=
```

Without these values the inspection is still saved and the PDF is stored in `storage/app/private/laporan-pdf/`, but the officer sees a warning that the upload failed.

## Running tests

Tests use an in-memory SQLite database, so they do not touch your MySQL data.

```bash
php artisan test
```

## Production deployment

Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`, point the web server's document root to the `public/` directory, make `storage/` and `bootstrap/cache/` writable, then run:

```bash
composer install --no-dev --optimize-autoloader
```

```bash
npm install && npm run build
```

```bash
php artisan migrate --force
```

```bash
php artisan storage:link
```

Add this cron entry so the scheduler runs:

```bash
* * * * * cd /path/to/digital-form-bandara && php artisan schedule:run >> /dev/null 2>&1
```

> [!IMPORTANT]
> Earlier versions stored PDF reports in the public folder. If `storage/app/public/laporan-pdf/` exists, move it so the reports are no longer downloadable without logging in:
>
> ```bash
> mkdir -p storage/app/private/laporan-pdf && mv storage/app/public/laporan-pdf/*.pdf storage/app/private/laporan-pdf/
> ```

## Troubleshooting

| Problem | Solution |
| ------- | -------- |
| `Table '...sessions' doesn't exist` | Set `SESSION_DRIVER=file` in `.env`. |
| `Unable to locate file in Vite manifest` | Run `npm run build`, or keep `npm run dev` running. |
| Form images do not appear | Run `php artisan storage:link`. |
| Sample accounts cannot log in | Make sure `HASH_PASSWORD_KEY` is empty. |
| Changes in `.env` have no effect | Run `php artisan config:clear`. |
