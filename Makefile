#!make
include .env

IMAGE_VERSION ?= latest

export IMAGE_VERSION

ps:
	docker compose -f docker-compose.production.yaml -p ${DOCKER_NAME} ps; \

serve:
	docker compose -f docker-compose.production.yaml -p ${DOCKER_NAME} up -d; \

serve-with-util:
	docker compose -f docker-compose.production.yaml -f docker-compose.util.yaml -p ${DOCKER_NAME} up -d; \

down:
	docker compose -f docker-compose.production.yaml -f docker-compose.util.yaml -p ${DOCKER_NAME} down; \

shell:
	docker compose -f docker-compose.production.yaml -p ${DOCKER_NAME} exec -it fpm sh; \

docker-build-web:
	docker build --build-arg IMAGE_VERSION=${IMAGE_VERSION} -f ops/${APP_ENV}/Dockerfile -t mrintis/web:${IMAGE_VERSION} .
