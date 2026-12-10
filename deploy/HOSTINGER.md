# Deploy Algoritha Cybersecurity on Hostinger

Use a separate Custom PHP/HTML website for the first deployment. The final public URL is `https://algoritha.in/`. Connect Git to the new website and leave live WordPress routing in place until the cutover.

## Set up the staging website

1. In hPanel, go to **Websites → Add website → Custom PHP/HTML → Use temporary domain**. Check its **FTP Accounts** or **SSH Access** panel for the absolute path to its website folder. The commands below use `SITE` for that folder, one level above `public_html`.
2. In the staging dashboard, go to **Advanced → Git → Connect with GitHub**. Authorize the destination repository, select branch `main` and deploy it to a Git checkout named `algoritha-cybersec` alongside `public_html`. If your Git screen only permits paths under `public_html`, clone with SSH and a repository-scoped read-only deploy key instead. The checkout must contain its Git metadata and be readable by SSH or cron.
3. In the staging dashboard, open **Databases** and confirm `u545411682_algoritha` and `u545411682_algoritha_user` are available to the staging site. The example config uses this database and the `enquiries` table. Update the config if staging uses a different database. Download the WordPress files and database backups separately before planning the live switch.
4. In SSH, set `SITE` to the actual website directory and run these commands once. The config file stays beside the site, outside `public_html` and the Git checkout.

```sh
SITE=/home/YOUR_ACCOUNT/domains/YOUR_STAGING_DOMAIN
REPO="$SITE/algoritha-cybersec"
mkdir -p "$SITE/algoritha-deploy"
chmod 755 "$SITE/algoritha-deploy"
if [ ! -e "$SITE/algoritha-deploy/local.php" ] && [ ! -L "$SITE/algoritha-deploy/local.php" ]; then
    install -m 600 "$REPO/config/production.example.php" "$SITE/algoritha-deploy/local.php"
fi
```

Set `APP_URL` to the staging HTTPS address in the private `algoritha-deploy/local.php`. The example sets `SITE_INDEXABLE` to `false`.

Keep the enquiry database settings in `algoritha-deploy/database.local.php`, beside `local.php` and outside `public_html`. The same file is used by every enquiry form and the deployment check. In a local checkout, its path is `config/database.local.php`. Git ignores that file. Existing installations may continue to use the database settings in their private `local.php`.

For the live Algoritha site, the protected `public_html/config/database.local.php` also works. Before uploading the file there, verify that `https://algoritha.in/config/database.local.php` returns HTTP 403. The app checks that location first.

For the Algoritha database shown in hPanel, use the following values when PHP runs on the same Hostinger plan.

| Setting | Value |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `u545411682_algoritha` |
| `DB_USER` | `u545411682_algoritha_user` |
| `DB_ENQUIRIES_TABLE` | `enquiries` |
| `DB_PASS` | Current MySQL password, set in the private file |

The hPanel Connection card lists `srv1830.hstgr.io` for remote clients and shows the database user's access level. Hostinger directs PHP sites on the same hosting plan to connect through `localhost`. [Hostinger connection guide](https://www.hostinger.com/support/1583552-how-to-find-your-mysql-database-details-in-hostinger/)

Verify that PHP 8.4 and `pdo_mysql` are available.

```sh
/opt/alt/php84/usr/bin/php -v
/opt/alt/php84/usr/bin/php -m
```

If the `enquiries` table was created manually with the complete schema from migrations `001` and `002`, proceed to the publisher. For a fresh database, run the migrations once using a temporary link in the private checkout.

```sh
ln -s "$SITE/algoritha-deploy/local.php" "$REPO/config/local.php"
/opt/alt/php84/usr/bin/php "$REPO/bin/migrate.php"
unlink "$REPO/config/local.php"
```

Use an empty staging `public_html`; move the temporary welcome page out first if Hostinger created one. Publish and test the staging site.

```sh
bash "$REPO/deploy/hostinger-publish.sh" "$SITE"
```

The publisher checks the database connection, table columns and ability to prepare the enquiry insert before activating the release. Preparing the insert checks permissions without creating a row. The publisher refuses a WordPress document root or a foreign index file. Visit the staging URL, inspect CSS and images, and submit test enquiries from the homepage, Contact and a service page. Check the rows in the staging database. The default CLI path can be overridden by setting `PHP_BIN` to a verified PHP 8.4+ executable.

If a form shows an error reference, search for that reference in the hosting account’s PHP error log. Hostinger stores it under `.logs/error_log_` followed by the domain name. Enable `logErrors` under **PHP Configuration → PHP options** if needed. The matching entry shows a configuration hint and any available database error codes. Keep the database password in the server-side config.

## Automatic deployment

The repository includes a GitHub Actions workflow that triggers on pushes to `main`. It requires `HOSTINGER_SSH_KEY`, `HOSTINGER_SSH_TARGET` and `HOSTINGER_HOST_FINGERPRINT` in GitHub, plus a server-side `deploy` command that pulls the checkout and invokes the publisher. The database password stays in the Hostinger config. Use the GitHub workflow or the hPanel Git and cron setup below for a given checkout.

If hPanel can keep the checkout outside `public_html`, turn on **Auto-deployment** in the Git panel. In hPanel, add a **Custom** cron job to run the publisher every five minutes, replacing the two example paths with your actual paths.

```sh
/bin/bash /home/YOUR_ACCOUNT/domains/YOUR_STAGING_DOMAIN/algoritha-cybersec/deploy/hostinger-publish.sh /home/YOUR_ACCOUNT/domains/YOUR_STAGING_DOMAIN
```

Hostinger processes the GitHub push and updates the private checkout. Cron then promotes the new commit and refreshes its public files. It skips an already active commit. With a manual SSH clone, configure the cron command to run `git -C "$REPO" pull --ff-only` before the publisher. Test a new commit on staging and check both Hostinger deployment history and cron output. This setup does not need a public custom webhook receiver.

To roll back the PHP release, give the publisher a previously tested commit SHA. Rollback re-publishes its code and assets. Database migrations and data have a separate backup and recovery plan. Remove old releases from the private `releases` directory periodically after confirming the active commit and retaining your rollback revision.

## Switch the live domain

Use a separate production database and host-side configuration. Set `APP_URL` to `https://algoritha.in` and enable indexing at cutover. Arrange with Hostinger how to connect the tested PHP site to that domain while keeping the seven WordPress form URLs and their submission handlers in service. Test that routing before switching traffic. The virtual-host bridge in [the generic deployment guide](README.md) requires server access and is not installed by this publisher. Verify the production forms and sitemap after switching.
