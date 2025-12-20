
.PHONY: help ### Display this list
help:
	@grep '^.PHONY: .* ###' Makefile | sed 's/\.PHONY: \(.*\) ### \(.*\)/\t\o33[0;34;1m\1\o33[0m: \2/'

.PHONY: init ### Initialize project
init:
	@cp .env.dev .env.dev.local
	@sed -i "s/LOCAL_UID=.*/LOCAL_UID=$(local_uid)/" .env.dev.local
	@$(docker_command_prefix) up --build -d
	@$(docker_command_prefix) exec php composer install

.PHONY: pull ### Pull required docker images
pull:
	@$(docker_command_prefix) pull

.PHONY: build ### Build project
build:
	@$(docker_command_prefix) build

.PHONY: up ### Start project
up:
	@$(docker_command_prefix) up -d

.PHONY: down ### Stop project
down:
	@$(docker_command_prefix) down

.PHONY: ps ### Check docker containers status
ps:
	@$(docker_command_prefix) ps -a

.PHONY: exec ### Check docker containers status
exec:
	@$(docker_command_prefix) exec -it php sh

.PHONY: test ### Run pest tests
test:
	@$(docker_command_prefix) exec php vendor/bin/pest --compact --fail-on-warning --fail-on-risky --profile

.PHONY: analyze ### Run static code analyze
analyze:
	@$(docker_command_prefix) exec php vendor/bin/phpstan analyse
	@$(docker_command_prefix) exec php vendor/bin/psalm
	@$(docker_command_prefix) exec php vendor/bin/phpcs src


.DEFAULT_GOAL := help
local_uid := $(shell id -u)
docker_command_prefix := docker compose -f compose.dev.yaml --env-file .env.dev.local
