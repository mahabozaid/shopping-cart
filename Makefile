run-app:
	docker compose up -d --build

stop-app:
	docker compose down

run-tests:
	docker compose exec app php artisan test

logs:
	docker compose logs -f
