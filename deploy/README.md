# Deploy Algoritha Security

For Hostinger Cloud or Web hosting, use [the Hostinger deployment guide](HOSTINGER.md) for the fixed public web root and automated publishing.

The PHP release serves www-facing pages from `public/`. The live domain in the supplied production configuration is `https://algoritha.in`. PHP 8.4+, the `pdo_mysql` and session extensions, and MySQL 8.4 are required. The compiled CSS and public assets are included.

## Set up the release

1. Extract the project outside the existing site's document root. Point a new PHP virtual host to the extracted project's `public/` directory. Enable HTTPS for the public endpoint, and enable Apache's rewrite and headers modules if using the included `public/.htaccess` rules. The runtime must be able to write to its PHP session directory.
2. Copy `config/production.example.php` to `config/local.php` and fill in the database host, port, name, username, password and enquiry table. Keep `config/local.php` outside the document root. Set `DB_SSL_CA` to the CA file on the host if the remote SQL service requires one. Prefer environment variables where supported. They override the file.
3. Create the database with the `utf8mb4` character set. Use SQL credentials with schema permissions for the migration, then run the application using a separate account with `INSERT` on the enquiry table. Run the preflight check with the same settings the application uses.

```sh
cp config/production.example.php config/local.php
# Enter the SQL settings before running the following commands.
php bin/migrate.php
php bin/preflight.php
```

The migration command is safe to rerun. If you already have saved enquiries, use the existing table name and back up the database before migrating. After migrations, preserve the existing table and configuration when upgrading the application.

## Stage and launch

1. Stage with `SITE_INDEXABLE=false` and set `APP_URL` to the staging HTTPS origin. Use an isolated database. Confirm the homepage, Contact and a service flow each save an enquiry and show their confirmation. Review the saved records using the SQL query in the project README. Assign the team member who will review the enquiry table and respond.
2. Keep the seven earlier forms on their existing application if they are still in use. Follow the split cutover below before replacing the public routes. Test the old form workflows and the new enquiry flows on staging.
3. Switch the production origin to the intended HTTPS domain. Enable indexing only once the site is ready. Check the production sitemap, robots.txt, canonical URLs, links and asset requests. The deployable PHP application writes enquiries to MySQL. The static Sites export is for review and opens email drafts.
4. Retain the prior site and back up the database before switching traffic. If a split cutover needs to be rolled back, restore the prior Apache configuration and reload Apache. Keep database data written while the new release was in service.

## Preserve the earlier forms

For an existing Apache site with working forms, keep its virtual host and run the new PHP app on a separate loopback-only virtual host, for example `127.0.0.1:8081`, with its document root set to the new release's `public/`. Configure that app with the public HTTPS origin. Enable `mod_proxy` and `mod_proxy_http` on the front server. Generate an Apache include from the app route registry.

```sh
php bin/legacy-bridge.php 8081 > algoritha-routes.conf
```

Install the generated include inside the existing HTTPS virtual host before any catch-all proxy. It sends the new routes and their assets to the new release and leaves other paths, including earlier forms and their handlers, with the existing site. The new app takes ownership of `/robots.txt`, `/sitemap.xml` and the specific asset files listed in the generated include. Check for any exact path conflicts and regenerate the include when routes or assets change. Test the server configuration with `apachectl configtest` before reloading.

On a host without Apache virtual host access, ask the host to set up the equivalent split using the generated route list. If you use a dedicated domain for the new site, the existing forms can continue on the original site while you decide which workflows to migrate.

## Rebuild assets

Node.js 22+ is needed for development and CSS builds. PHP hosting can serve the included CSS directly.

```sh
npm ci
npm run build
```
