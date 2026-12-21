# SawyerLab WordPress website

A self-hosted WordPress site for **sawyerlab.co.uk**, packaged with Docker Compose and a custom cyber-green SawyerLab theme.

## Architecture

- **WordPress + Apache/PHP 8.3** serves the site and admin dashboard.
- **MariaDB 11.4** stores content and settings on a private Docker network.
- **Custom SawyerLab theme** lives in Git and retains the responsive cyber design.
- **Must-use security plugin** protects `/private/` across HTML, REST, search, and sitemaps.
- **WP-CLI setup profile** performs first installation and creates starter pages/projects.
- **Named volumes** persist WordPress, uploads, and database data.

The repository contains no production passwords or database data. Secrets belong in an untracked `.env` file.

## Requirements

- Docker Engine and Docker Compose v2
- Git
- A server with a stable LAN address
- Nginx Proxy Manager or another HTTPS reverse proxy for public deployment

## 1. Clone and configure

```bash
git clone https://github.com/itinfosec/sawyerlab-website.git
cd sawyerlab-website
cp .env.example .env
```

Generate different long random values for the database user, MariaDB root user, and WordPress administrator. On Linux, one option is `openssl rand -base64 36`.

Edit `.env` and replace every `CHANGE_ME` value:

```dotenv
WORDPRESS_DB_NAME=sawyerlab
WORDPRESS_DB_USER=sawyerlab
WORDPRESS_DB_PASSWORD=a-long-random-database-password
MARIADB_ROOT_PASSWORD=a-different-long-random-root-password
WORDPRESS_TABLE_PREFIX=sl_
WORDPRESS_PORT=8080
WORDPRESS_DEBUG=0

WP_URL=https://sawyerlab.co.uk
WP_TITLE=SawyerLab
WP_ADMIN_USER=your-non-obvious-admin-name
WP_ADMIN_PASSWORD=a-long-unique-admin-password
WP_ADMIN_EMAIL=you@example.com

SAWYERLAB_GITHUB_USERNAME=itinfosec
SAWYERLAB_STATUS_URL=
```

Important:

- `WP_URL` must be the final visitor address. Use `http://localhost:8080` only for local-only installation.
- Never reuse the database root, database user, or administrator passwords.
- Never commit `.env`; Git already ignores it.
- GitHub username and status URL are public theme settings, not secrets.

## 2. Start WordPress

```bash
docker compose up -d --build db wordpress
docker compose ps
```

Wait until `sawyerlab-wordpress` is healthy, then run the one-time setup:

```bash
docker compose --profile setup run --rm wpcli
```

The setup is safe to run again. It activates the theme, configures clean permalinks, creates the core pages, selects the homepage/blog page, creates starter Projects, and applies basic settings.

Open:

- Website: `http://SERVER-LAN-IP:8080`
- Admin: `http://SERVER-LAN-IP:8080/wp-admin/`
- Private portal: `http://SERVER-LAN-IP:8080/private/`

If `WP_URL` uses HTTPS before the proxy is configured, use the domain after completing the proxy steps.

## 3. Configure content

Sign in to `/wp-admin/` and edit:

- **Pages** for About, Contact, Services, and Private content
- **Posts** for the public field-notes blog
- **Projects** for homelab projects
- **Settings → General** for the site title and administrator email
- **Appearance → Menus** to replace the built-in navigation fallback if desired

The homepage and Services layouts are theme templates. Projects and blog content populate dynamically from WordPress.

The theme source is in `wp-content/themes/sawyerlab/`. Dashboard theme-file editing is deliberately disabled; edit the Git-tracked theme and deploy through Git.

## 4. Nginx Proxy Manager

### NPM on the same Docker host

The stack creates a network named `sawyerlab`. Attach the Nginx Proxy Manager application container to it:

```yaml
services:
  app:
    networks:
      - default
      - sawyerlab

networks:
  sawyerlab:
    external: true
```

Recreate NPM, then add a Proxy Host:

- Domain Names: `sawyerlab.co.uk`, `www.sawyerlab.co.uk`
- Scheme: `http`
- Forward Hostname: `sawyerlab-wordpress`
- Forward Port: `80`
- Block Common Exploits: enabled
- Websocket Support: optional
- SSL: request a Let's Encrypt certificate
- Force SSL: enabled
- HTTP/2 Support: enabled

WordPress understands NPM's `X-Forwarded-Proto` header, preventing HTTPS redirect loops.

### NPM on another host

Forward NPM to the WordPress server's private LAN address on port `8080`. Restrict port 8080 so only NPM or trusted LAN clients can reach it. Never forward port 8080 directly from the internet.

## 5. DNS and router

Create DNS records pointing to the public address used by NPM:

```text
A     @       YOUR_PUBLIC_IPV4
A     www     YOUR_PUBLIC_IPV4
```

Forward TCP ports 80 and 443 to the NPM host. If your ISP uses CGNAT, use a secure tunnel or VPS ingress instead of direct port forwarding.

## Private portal security

`/private/` invokes WordPress authentication before rendering. Unauthenticated visitors are redirected to the login screen and returned after login.

The must-use plugin also:

- blocks unauthenticated REST API access to the private page;
- excludes it from public REST collections, search, archives, and XML sitemaps;
- sends no-cache and `noindex` directives;
- remains active independently of ordinary plugins.

Only store content there that every WordPress user account may see. For per-user roles or highly sensitive administration, add Authentik, Authelia, Tailscale, or Cloudflare Access.

## Status integration

Set `SAWYERLAB_STATUS_URL` to a public Uptime Kuma or equivalent status page:

```dotenv
SAWYERLAB_STATUS_URL=https://status.sawyerlab.co.uk
```

Restart after changing environment values:

```bash
docker compose up -d --force-recreate wordpress
```

Do not publish private IP addresses, internal hostnames, or administrative endpoints.

## Updates

```bash
git pull --ff-only
docker compose up -d --build
```

Inspect status and logs:

```bash
docker compose ps
docker compose logs -f wordpress
docker compose logs -f db
```

WordPress minor core updates are enabled. Review major WordPress, theme, and plugin updates after taking a backup.

## Backups

GitHub backs up theme and deployment configuration—not the content database, uploads, or `.env`.

Database backup (run after loading `.env` into your shell or substitute the values explicitly):

```bash
docker compose exec -T db mariadb-dump \
  -u root -p"$MARIADB_ROOT_PASSWORD" \
  "$WORDPRESS_DB_NAME" > sawyerlab-backup.sql
```

For automated backups, use a dedicated backup container or scheduled host task and send encrypted copies off-host. Also back up the `wordpress_data` volume and `.env` securely. Test restoration periodically.

## Resetting a test installation

This command erases the database, uploads, and all named-volume data:

```bash
docker compose down -v
```

Do not run it on production unless intentional and verified backups exist.

## Repository layout

```text
Dockerfile
docker-compose.yml
docker/apache-security.conf
scripts/wp-install.sh
wp-content/
  mu-plugins/sawyerlab-security.php
  themes/sawyerlab/
```
