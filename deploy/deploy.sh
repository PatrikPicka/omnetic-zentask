#!/bin/sh
# Runs on the droplet (called by .github/workflows/deploy.yml over SSH): ./deploy.sh <image-tag>
# Pulls the new images, restarts what changed, and waits until the stack is healthy.
set -eu
cd "$(dirname "$0")"

TAG="${1:?usage: deploy.sh <image-tag>}"
COMPOSE="docker compose --env-file .env -f docker-compose.prod.yml"

# Remember the tag, so a manual `docker compose up` on the server keeps running this release.
if grep -q '^IMAGE_TAG=' .env; then
	sed -i "s/^IMAGE_TAG=.*/IMAGE_TAG=${TAG}/" .env
else
	echo "IMAGE_TAG=${TAG}" >> .env
fi

$COMPOSE pull --quiet
# php runs the migrations in its entrypoint before php-fpm starts; web and caddy wait for it to be healthy.
$COMPOSE up -d --remove-orphans --wait --wait-timeout 180

docker image prune -f --filter "until=168h" >/dev/null
echo "Deployed ${TAG}"
