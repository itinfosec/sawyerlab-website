# SawyerLab website

A deployable React/Vite website for **sawyerlab.co.uk**, with a cyber-inspired responsive design, light/dark themes, subtle motion, project and blog placeholders, optional GitHub/status links, and a genuinely server-protected private portal.

## What is included

- Public pages: Home, About, Services, Projects, Blog and Contact
- Original SawyerLab wordmark and circuit-style `S` mark (SVG favicon included)
- Responsive navigation and layouts, accessible reduced-motion support
- Persistent dark/light theme
- Optional GitHub and external status-page integration
- A private area at `/private/` protected by Nginx Basic Authentication
- Multi-stage Docker image, health check and Docker Compose configuration
- Sensible security headers and long-lived immutable asset caching

All project descriptions, posts and private dashboard cards are clearly marked starter content. The email address is a placeholder until you confirm it exists.

## Quick start with Docker

Requirements: Docker Engine with Docker Compose.

1. Copy the environment template:

   ```powershell
   Copy-Item .env.example .env
   ```

2. Create the private portal password file (PowerShell):

   ```powershell
   .\scripts\create-password.ps1 -Username admin
   ```

   The password is requested without displaying it. The generated `secrets/.htpasswd` is ignored by Git and mounted read-only into the container.

   On Linux/macOS, the equivalent is:

   ```sh
   mkdir -p secrets
   docker run --rm -it --entrypoint htpasswd httpd:2.4-alpine -nB admin > secrets/.htpasswd
   ```

3. Optionally edit `.env`:

   ```dotenv
   VITE_GITHUB_USERNAME=your-github-name
   VITE_STATUS_URL=https://status.sawyerlab.co.uk
   PRIVATE_REALM=SawyerLab Private
   ```

   `VITE_*` values are compiled into the public browser bundle. Never put secrets or API tokens in them. Leaving them blank produces honest “unconfigured” states in the interface.

4. Build and start:

   ```powershell
   docker compose up -d --build
   ```

5. Open [http://localhost:8080](http://localhost:8080). The private portal is at [http://localhost:8080/private/](http://localhost:8080/private/).

To stop it, run `docker compose down`. Rebuild after changing public integration values or site content.

## Local development

```powershell
npm install
npm run dev
```

Vite's development server previews the public React app only. Test authentication and the private area through Docker, because Nginx—not React—enforces that boundary.

## Why the private area is actually private

The private HTML is copied to `/usr/share/nginx/private`, outside the public React document root. Nginx's `/private/` location checks `secrets/.htpasswd` before serving any file from there. React contains only a link to the portal; it does not contain, fetch or hide the private content.

Basic Authentication must only be used over HTTPS in production. For stronger identity controls, place an identity-aware proxy such as Authentik, Authelia, Cloudflare Access or Tailscale in front of `/private/`. Never expose sensitive internal dashboards directly to the internet.

## Nginx Proxy Manager deployment

### Option A: NPM on the same Docker host (recommended)

Attach the existing Nginx Proxy Manager service to the `sawyerlab` network. In NPM's Compose file:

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

Then recreate NPM and add a Proxy Host:

- Domain Names: `sawyerlab.co.uk` and optionally `www.sawyerlab.co.uk`
- Scheme: `http`
- Forward Hostname / IP: `sawyerlab-web`
- Forward Port: `8080`
- Websockets Support: optional; not required by this site
- Block Common Exploits: on
- SSL: request a Let's Encrypt certificate, enable Force SSL and HTTP/2

The public DNS `A`/`AAAA` records must point to your public IP, and ports 80/443 must reach Nginx Proxy Manager. Do not forward port 8080 from your router.

### Option B: NPM on another host

Forward to the Docker host's private LAN address on port `8080` (for example `192.168.1.20:8080`). Restrict that port with the host firewall so it is reachable only from the NPM host or trusted LAN.

### Private portal access

The bundled Nginx authentication works behind NPM without extra configuration. You may also create an NPM Access List, but treat that as an additional layer rather than a replacement unless you deliberately remove the bundled private files and authentication configuration.

## GitHub integration options

The default integration is deliberately token-free: setting `VITE_GITHUB_USERNAME` links visitors to a public GitHub profile. Add repository URLs in `src/data.js` when the projects exist.

If you later want live repository data, do not embed a GitHub token in React. Fetch GitHub from a small server-side API, cache the response, and expose only the public fields needed by the page. GitHub's unauthenticated API can also be used for low-traffic public data but is rate-limited.

## Status and uptime

Set `VITE_STATUS_URL` to a public Uptime Kuma status page (or another public status service). The homepage will then link to it and label availability as live. When it is blank, the page explicitly says that status is not configured instead of inventing uptime.

For Uptime Kuma, create a public status page, add monitors for the public URL and any safe-to-disclose services, then use a separate hostname such as `status.sawyerlab.co.uk`. Avoid publishing internal hostnames, private IP addresses or administrative endpoints.

## Content to customise before launch

1. Replace `hello@sawyerlab.co.uk` if the mailbox is not active.
2. Edit project names, descriptions and repository URLs in `src/data.js`.
3. Replace “Coming soon” blog cards or connect a content source.
4. Replace the private dashboard placeholders in `private/index.html`.
5. Set GitHub/status values in `.env` and rebuild.
6. Confirm DNS, HTTPS, backups and monitoring before public launch.

## Useful commands

```powershell
npm run build
npm run lint
docker compose config
docker compose logs -f sawyerlab-web
docker compose ps
```
