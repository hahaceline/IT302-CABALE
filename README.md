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

