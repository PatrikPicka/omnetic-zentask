#!/bin/sh
# Makes `docker compose up` enough on a clean machine: vendors, database and schema are ready before php-fpm starts.
set -e

if [ "$1" = "php-fpm" ]; then
	if [ "${APP_ENV:-dev}" != "prod" ] && [ ! -f vendor/autoload_runtime.php ]; then
		echo "[zentask] Installing composer dependencies…"
		composer install --no-interaction --no-progress --prefer-dist
	fi

	echo "[zentask] Waiting for the database…"
	i=0
	until php bin/console dbal:run-sql -q "SELECT 1" >/dev/null 2>&1; do
		i=$((i + 1))
		if [ "$i" -ge 60 ]; then
			echo "[zentask] Database is not reachable, giving up." >&2
			php bin/console dbal:run-sql "SELECT 1"
			exit 1
		fi
		sleep 1
	done

	echo "[zentask] Running migrations…"
	php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

	if [ "${APP_ENV:-dev}" != "prod" ]; then
		# The test database (created by docker/postgres/init.sql) gets the same schema, so `make test` works right away.
		APP_ENV=test php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration -q || true
	fi
fi

exec docker-php-entrypoint "$@"
