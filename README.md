# Algoritha Security

Algoritha Security uses plain HTML pages, CSS and vanilla JavaScript. PHP 8.4 handles routing and the single enquiry endpoint. All enquiry forms save to the same MySQL table.

## Project layout

| Path | Purpose |
| --- | --- |
| `public/` | Web document root, PHP entry point and Apache rules |
| `public/css/` | Browser-ready styles, including compiled minified Tailwind CSS |
| `public/js/` | Site and page-specific JavaScript modules |
| `public/assets/` | Images, fonts and video |
| `html/` | Ready-to-serve HTML pages |
| `php/` | Routing and the shared enquiry handler |
| `php/templates/` | Shared page layout and form used to generate the HTML |
| `resources/css/` | Tailwind source and shared design styles |
| `content/` | Service descriptions, editorial copy and testimonial content |
| `config/` | Environment configuration and an example local config |
| `database/migrations/` | Versioned MySQL schema changes |
| `bin/` | CLI tools for migrations, HTML generation and preview export |
| `dist/` | Generated HTML preview, public assets, robots.txt and redirect rules |
| `licenses/` | Licence for the bundled Manrope font |

## Run locally

Install PHP 8.4+ with `pdo_mysql` and sessions enabled, and make sure PHP can write to its session storage. Run MySQL 8.4 and create an empty database with the `utf8mb4` character set. Node.js 22+ and npm are needed only when rebuilding CSS. The source includes the compiled CSS.

```sh
cp config/local.example.php config/local.php
# Set the MySQL credentials and enquiry table name in config/database.local.php.
php bin/migrate.php
php -S 127.0.0.1:8080 -t public public/router.php
```

Open [http://127.0.0.1:8080](http://127.0.0.1:8080). The homepage, Contact and service pages use the same form and submit to `/enquiry/`. Pages load without a database connection.

Run the following against your database to review saved enquiries. Substitute your table name for `enquiries` if you changed the default.

```sql
SELECT id, name, email, organisation, service, security_domain, message, source_path, created_at
FROM enquiries
ORDER BY id DESC;
```

The files in `html/` are served as written. To update all pages from their shared layout, form or service content, run `php bin/build-html.php`. For changes that also affect CSS, rebuild both from source.

```sh
npm ci
npm run build
```

Use `npm run watch:css` for continuous CSS builds. Add a service in `content/services.php` to create its detail page, sitemap entry and contact form option. Register other informational pages in `php/routes.php`.

After changing CSS or JavaScript, bump `ASSET_VERSION` in `php/View.php` and run `php bin/build-html.php`. Every page uses that version in its stylesheet and script URLs so browsers request the updated files.

## Browser preview

Run the preview export with the intended preview origin.

```sh
APP_URL=https://preview.example.com php bin/export-preview.php
```

The generated `dist/` directory contains a static copy of the site. ChatGPT Sites serves this export. The preview uses email drafts for enquiries and serves page-level `noindex` directives. Its robots.txt allows crawlers to read these directives and omits the production sitemap. To accept and store website enquiries, deploy the PHP application with MySQL.

## URLs and indexing

The homepage is at the domain root. Pages use readable paths such as `/about-us/`, `/contact-us/`, and `/our-services/digital-forensics/`. The PHP router permanently redirects known legacy `.html` and `.php` links to their clean paths. The static export includes equivalent redirect rules for compatible hosts.

Each primary page supplies its own title, meta description and social sharing metadata. The PHP application publishes `/sitemap.xml` from the route registry when `APP_ENV=production` and `SITE_INDEXABLE=true`. The sitemap lists the canonical pages on `APP_URL`, and `/robots.txt` points crawlers to it. Older service aliases declare their preferred service URLs and stay out of the sitemap. The Red Teaming editorial preview and standalone legacy service pages use `noindex` and also stay out of the sitemap.

## Configuration

Site settings can be set in `config/local.php` or through environment variables. Keep all MySQL settings in the private `config/database.local.php` file. On Hostinger, put it in `algoritha-deploy/` outside `public_html`.

| Setting | Description |
| --- | --- |
| `APP_URL` | Canonical site origin, for example `https://algoritha.in`. Use HTTPS in production. |
| `APP_ENV` | Set to `production` on a hosted release. The default is `local`. |
| `SITE_INDEXABLE` | Set to `true` when ready for indexing. This setting only takes effect in production. |
| `DB_HOST`, `DB_PORT` | MySQL host and port. |
| `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL database and credentials. |
| `DB_ENQUIRIES_TABLE` | Enquiry table name, default `enquiries`. Use up to 64 letters, digits or underscores. |
| `DB_SSL_CA` | Optional CA file path for a remote MySQL connection with certificate verification. |

The same table setting is used by the migration command and every enquiry form. For an existing installation with saved enquiries, keep its current table name and run the migration to add the domain and source-page fields.

## Private enquiries dashboard

The dashboard at `/admin/` reads the existing enquiry table. It provides enquiry counts, daily activity, a service breakdown, search, service and date filters, and individual enquiry details. The dashboard uses read-only database transactions and requires no schema changes.

Set two values in the private `config/local.php` file. On Hostinger, edit `algoritha-deploy/local.php`, outside `public_html`. The dashboard returns a 404 until both values are set to valid credentials.

```php
'DASHBOARD_USERNAME' => 'your-chosen-username',
'DASHBOARD_PASSWORD_HASH' => 'paste-the-generated-hash-here',
```

Generate the hash in Bash using the PHP 8.4 CLI. Use a unique password and keep it in your password manager.

```bash
read -r -s -p 'Dashboard password: ' algoritha_dashboard_password
printf '\n'
printf '%s' "$algoritha_dashboard_password" | php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;'
unset algoritha_dashboard_password
```

Keep the hash in the private configuration or server environment. Leave the public website credentials and database settings in place. PHP needs write access to its session storage and a private directory for sign-in limits. The default directory is `dashboard-state` next to the private `local.php`. Set `DASHBOARD_STATE_DIR` to an absolute path outside the web document root if you need a different location. Production sign-in requires HTTPS. Replacing the hash invalidates existing dashboard sessions.

## Deploy to PHP hosting

Use the [deployment guide](deploy/README.md) for server setup, the SQL template, preflight checks, and the option to keep earlier forms available during the cutover. The shared `/enquiry/` endpoint issues session tokens separately, so the HTML files can be cached.

## Existing site migration

The first build keeps `/`, `/about-us/`, `/our-services/`, `/centre-for-police-technology/` and `/contact-us/`. These specialised workflows still need migration or an equivalent destination before a full domain cutover.

| Existing path | Workflow |
| --- | --- |
| `/product-demo-request-form/` | Product demo requests |
| `/webinar-registration/` | Webinar registration |
| `/empanelment-of-experts-in-police-technology-by-centre-for-police-technology/` | Expert empanelment |
| `/police-personnel-registration-form/` | Police personnel registration |
| `/fraud-investigator/` | Investigator applications |
| `/nomination-for-excellence-award/` | Award nominations |
| `/fraud-case-information-form/` | Fraud examination intake |

The public service information and contact details are based on the existing [Algoritha website](https://algoritha.in/). The wordmark comes from the existing Algoritha hero concepts. The data-centre image is illustrative.
