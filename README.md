# IT302-CABALE - Docker Compose Self-Container Setup

A self-contained Docker Compose environment for PHP and MySQL web application development.

## Included Services

This project contains the following services:

- **Nginx** – Web server (Ports 80, 443)
- **PHP 8.2** – Application server using custom Dockerfile
- **MySQL 8.0** – Database server (Port 3306)
- **phpMyAdmin** – Database management interface (Port 8080)
- **Workspace** – Development container with PHP, Composer, Git, Node.js, and npm
- **Redis** – Cache service (Port 6379)
- **MailHog** – Email testing service (SMTP Port 1025, Web UI Port 8025)


# Requirements

Before running this project, make sure you have:

- Docker Desktop installed and running
- Git installed


# How to Run

Clone this repository:

```bash
git clone https://github.com/hahaceline/IT302-CABALE.git