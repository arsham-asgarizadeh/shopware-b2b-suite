.PHONY: install test test-unit test-integration test-coverage stan cs fix \
        docker-up docker-down docker-build docker-logs \
        queue queue-stop migrate ci shell

# ─── Dependencies ────────────────────────────────────────────────────────────

install:
	composer install

# ─── Quality ─────────────────────────────────────────────────────────────────

test:
	./vendor/bin/phpunit

test-unit:
	./vendor/bin/phpunit --testsuite Unit

test-integration:
	./vendor/bin/phpunit --testsuite Integration

test-coverage:
	./vendor/bin/phpunit --coverage-html .coverage

stan:
	./vendor/bin/phpstan analyse --memory-limit=512M

cs:
	./vendor/bin/ecs check

fix:
	./vendor/bin/ecs check --fix

ci: stan cs test-unit

# ─── Docker ──────────────────────────────────────────────────────────────────

docker-up:
	docker compose up -d

docker-down:
	docker compose down

docker-build:
	docker compose build --no-cache

docker-logs:
	docker compose logs -f

shell:
	docker compose exec php-fpm sh

# ─── Application ─────────────────────────────────────────────────────────────

queue:
	php bin/console messenger:consume b2b_erp_sync b2b_inventory --with-all-middlewares -vv

queue-stop:
	php bin/console messenger:stop-workers

migrate:
	php bin/console database:migrate --all B2BSuite
