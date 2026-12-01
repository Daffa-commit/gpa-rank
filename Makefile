.PHONY: up down logs shell test

up:
	docker compose up --build

down:
	docker compose down

logs:
	docker compose logs -f app

shell:
	docker compose exec app sh

test:
	docker compose exec app php artisan test
