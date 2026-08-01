# IT302 - Docker Compose Self-Container Template

A self-contained Docker Compose environment with:

- Nginx – Web server (ports 80, 443)
- PHP 8.2 (Devilbox base, custom Dockerfile) – Application server
- MySQL 8.0 – Database (port 3306)
- phpMyAdmin – Database management UI (port 8080)
- Workspace – Development container with PHP, Composer, Git, Node, npm
- Redis – Cache (port 6379)
- Mailhog – Email testing (SMTP 1025, Web UI 8025)

---

## Requirements

- Docker Desktop installed and running
- Git

---

## How to Run

Clone the repository:

```bash
git clone https://github.com/hahaceline/IT302-CABALE.git

docker-compose ps -a
docker-compose logs
docker-compose exec workspace bash
docker-compose exec php bash
docker-compose exec php php -v
docker-compose restart php
docker-compose build php
docker-compose down


Access Points
Service	URL / Port
Website	http://localhost
phpMyAdmin	http://localhost:8080
Mailhog UI	http://localhost:8025
MySQL	localhost:3306
Redis	localhost:6379


Notes
mysql/data and redis/data are ignored by Git (persistent runtime data, not source code).
PHP configuration lives in php/conf.d/php.ini.
Nginx configuration lives in nginx/conf.d/default.conf.