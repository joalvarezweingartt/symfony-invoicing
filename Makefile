.PHONY: setup test serve clean

setup:
	composer install

test:
	vendor/bin/phpunit

serve:
	symfony server:start

clean:
	rm -rf vendor var/cache

docker-build:
	docker compose build

docker-up:
	docker compose up -d
