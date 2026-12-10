# Deployment

A push to `main` runs CI. If it passes, both images go to the GitHub Container Registry and the droplet pulls them.

```
push to main ─► CI (tests, PHPStan, lint) ─► build images ─► ghcr.io/<owner>/<repo>/{php,web}:<sha> ─► SSH: deploy.sh <sha> ─► health check
```

## The production stack (`deploy/`)

| Container | Image | Role |
| --- | --- | --- |
| `caddy` | `caddy:2-alpine` | HTTPS with automatic Let's Encrypt certificates, HSTS, compression |
| `web` | `…/web` (`docker/web/Dockerfile`) | nginx with the built SPA, passes `/api` to PHP-FPM |
| `php` | `…/php` (`docker/php/Dockerfile`, target `prod`) | Symfony in prod mode, runs migrations on start |
| `database` | `postgres:18-alpine` | Data in the `db-data` volume |

Sessions live in a volume, so a release does not log anybody out. Only Caddy publishes ports (80/443). The database and PHP are reachable only inside the Docker network.

## One-time droplet setup

A small droplet is enough (1 vCPU / 1 GB, Ubuntu 24.04).

1. **Point DNS**: an `A` record for your domain (e.g. `zentask.example.com`) to the droplet's IP.
2. **Install Docker**: `curl -fsSL https://get.docker.com | sh`
3. **Deploy user**:
   ```bash
   adduser --disabled-password deploy && usermod -aG docker deploy
   mkdir -p /opt/zentask && chown deploy:deploy /opt/zentask
   ```
   Put the public half of a new SSH key pair into `/home/deploy/.ssh/authorized_keys`.
4. **Firewall**: allow 22, 80 and 443 (`ufw allow OpenSSH && ufw allow 80,443/tcp && ufw allow 443/udp && ufw enable`).
5. **Configuration**: copy `deploy/.env.example` to `/opt/zentask/.env` and fill it in. Generate `APP_SECRET` and `POSTGRES_PASSWORD` with `openssl rand -hex 32`.
6. **GitHub** (Settings → Secrets and variables → Actions → *Secrets*). Everything is a secret, because the repository is public and secrets are masked in the logs:
   - `DROPLET_HOST` (IP or host name), `DROPLET_USER` (`deploy`), `DOMAIN`
   - `DROPLET_SSH_KEY` (the private key), `DROPLET_KNOWN_HOSTS` (output of `ssh-keyscan <host>`)

   Workflows started from forks never receive these secrets, and the deploy runs only on pushes to `main`.

Then push to `main`, or run the **Deploy** workflow by hand. Without the `DROPLET_HOST` secret the workflow still builds and pushes the images, and skips the deploy step.

## Operations

```bash
cd /opt/zentask
docker compose -f docker-compose.prod.yml ps                 # health of the containers
docker compose -f docker-compose.prod.yml logs -f php        # API logs
sh deploy.sh <older-sha>                                      # roll back to an earlier image
docker compose -f docker-compose.prod.yml exec database pg_dump -U zentask zentask > backup.sql
```

Migrations run when the PHP container starts. Write them so the previous release still works with the new schema (add first, remove a release later); then a rollback is safe.
