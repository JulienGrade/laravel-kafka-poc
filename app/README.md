# Laravel + Kafka (Redpanda) — POC de démonstration

Ce projet est un **POC pédagogique** montrant comment intégrer **Kafka avec Laravel**.

Il met en place :
- un **producer HTTP** (API REST),
- un **consumer Kafka** via commande Artisan,
- un broker **Kafka-compatible** (Redpanda),
- un environnement **100 % Dockerisé**,
- un démarrage **automatique** (Kafka, topic et application).

L’objectif est de fournir une base **simple, reproductible et compréhensible** pour une démonstration Kafka avec Laravel.

---

## Stack technique

- Laravel 12
- PHP 8.4
- Kafka-compatible broker : **Redpanda**
- Kafka UI
- Docker & Docker Compose

---

## Prérequis

- Docker
- Docker Compose

> Aucune installation locale de PHP, Composer ou Kafka n’est nécessaire.

---

## Installation

```bash
git clone <url-du-repo>
cd laravel-kafka-poc/app
docker compose up -d --build
```
## Vérification

- Laravel : http://localhost:8000  
- Kafka UI : http://localhost:8080  

Le topic Kafka `demo.poc` doit être visible dans Kafka UI.

## Test rapide Kafka

### Lancer le consumer
```bash
docker compose exec app php artisan consume:demo-poc
```
Laisser le consumer tourner dans ce terminal, puis ouvrir un second terminal.

Publier un message :
```
curl -X POST -H "Accept: application/json" http://localhost:8000/api/produce
```
Le message doit apparaître dans la console du consumer.
