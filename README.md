# ShopCraft

A full e-commerce web application built from scratch using a custom PHP MVC framework — no Laravel, no Symfony. Built as a demonstration of core web development skills.

## Tech stack

- **PHP 8.2** — custom MVC framework (Router, Controllers, Models, Views)
- **MySQL 8** — relational database with PDO
- **Nginx** — web server with clean URL routing
- **Docker** — fully containerised dev environment
- **JavaScript** — live cart updates, search filtering, toast notifications
- **CSS** — responsive grid layout, no frameworks

## Architecture
shopcraft/
├── public/          # Web root — index.php entry point, CSS, JS
├── app/
│   ├── Core/        # Framework engine: Router, Controller, Model, Database
│   ├── Controllers/ # Request handlers (HomeController, ProductController, CartController)
│   ├── Models/      # Database layer (Product)
│   └── Views/       # HTML templates with layouts
├── config/          # Database configuration
└── docker/          # Nginx config

## Features

- Custom PHP router — maps URLs to controllers without any framework
- OOP Model layer — Singleton database connection, base Model with CRUD
- Product catalogue — listing with live search and category filtering
- Product detail — quantity selector, image placeholder
- Shopping cart — add/remove items, live counter, session-based persistence
- Toast notifications — non-blocking feedback on cart actions
- Responsive design — works on mobile and desktop

## Getting started

**Requirements:** Docker, Git

```bash
git clone https://github.com/YOURUSERNAME/shopcraft.git
cd shopcraft
docker compose up --build -d
```

Open `http://localhost:8080`

## Key concepts demonstrated

- **MVC pattern** — strict separation of data (Model), logic (Controller) and presentation (View)
- **OOP** — abstract base classes, inheritance, Singleton pattern, namespaces
- **PDO** — prepared statements to prevent SQL injection
- **Docker** — multi-container setup with Nginx, PHP-FPM and MySQL communicating over a private network
- **Git workflow** — feature branches merged into main

