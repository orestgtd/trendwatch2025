.PHONY: arch test serve autoload stan fresh

### Testing

arch:
	php artisan test tests/Architecture $(if $(TEST),--filter=$(TEST))

test:
	php artisan test $(if $(TEST),--filter=$(TEST))

# Example usage: make unit TEST=SecurityTest
unit:
	php artisan test --testsuite=Unit $(if $(TEST),--filter=$(TEST))

# Example usage: make feature TEST=TradesImportTest
feature:
	php artisan test --testsuite=Api $(if $(TEST),--filter=$(TEST))
	php artisan test --testsuite=Integration $(if $(TEST),--filter=$(TEST))

# Example usage: make api TEST=TradesImportTest
api:
	php artisan test --testsuite=Api $(if $(TEST),--filter=$(TEST))

# Example usage: make integration TEST=TradesImportTest
integration:
	php artisan test --testsuite=Integration $(if $(TEST),--filter=$(TEST))

coverage:
	php -d pcov.enabled=1 ./vendor/bin/pest --coverage-html coverage

property:
	php artisan test --testsuite=Property $(if $(TEST),--filter=$(TEST))

#### Mutation testing

mutate:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --bail --retry

mutate-app:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --retry --path=app/Application

mutate-domain:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --retry --path=app/Domain

mutate-foundation:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --retry --path=app/Foundation

mutate-infra:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --retry --path=app/Infrastructure

mutate-pres:
	php -d pcov.enabled=1 -d memory_limit=2G ./vendor/bin/pest --mutate --everything --retry --path=app/Presentation

### General

serve:
	php artisan serve

# Example usage: make autoload, make dump, make reload
autoload dump reload:
	composer dump-autoload

stan:
	./vendor/bin/phpstan analyse --memory-limit=2G

### Database

fresh:
	php artisan migrate:fresh
