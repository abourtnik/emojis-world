.PHONY: help, connect, bun, reset, start, stop, optimize, update, install, deploy, test, logs, lint, format, helpers
.DEFAULT_GOAL=help

help: ## Show help options
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'

connect: ## Enter in php container
	docker exec -it php_container /bin/bash

bun: ## Enter in bun container
	docker exec -it bun_container /bin/sh

reset: ## Reset database and run seeders
	docker exec -it php_container php artisan migrate:fresh --seed

start: ## Start dev server
	docker compose -p emojisworld up -d
	@echo "\nDevelopment servers launched !\n"
	@echo "🌏 Web: http://emojisworld.local"
	@echo "🛠️  API: http://api.emojisworld.local/v1"

stop: ## Stop dev server
	docker compose -p emojisworld down

optimize: ## Clear application cache
	docker exec -it php_container php artisan optimize

update: ## Update application
	composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
	php artisan migrate --force
	php artisan patch --force
	php artisan optimize

install: ## Install application
	cp .env.example .env
	docker compose -p emojisworld up -d
	docker exec -it php_container composer install
	docker exec -it php_container php artisan key:generate
	docker exec -it php_container php artisan storage:link
	docker exec -it php_container php artisan db:create
	docker exec -it php_container php artisan db:create emojisworld_test
	docker exec -it php_container php artisan migrate
	docker exec -it php_container php artisan db:seed
	docker exec -it php_container php artisan scout:import "App\Models\Emoji"
	docker exec -it php_container php artisan optimize
	docker exec -it php_container php artisan cache:clear
	make helpers

deploy: ## Deploy application
	git pull origin main
	make update

test: ## Run test
	docker exec -it php_container php artisan config:clear
	docker exec -it php_container php artisan test --env=testing --stop-on-failure $(if $(FILTER),--filter $(FILTER))

logs: ## See last logs
	docker exec -it php_container tail -f storage/logs/laravel.log

lint: ## Execute Larastan
	docker exec -it php_container ./vendor/bin/phpstan analyse --memory-limit=2G

format: ## Execute Laravel Pint
	docker exec -it php_container ./vendor/bin/pint

helpers: ## Generate Helpers
	docker exec -it php_container php artisan ide-helper:generate
	docker exec -it php_container php artisan ide-helper:models -F helpers/ModelHelper.php -M
	docker exec -it php_container php artisan ide-helper:meta
