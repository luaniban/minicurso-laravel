# Minicurso de Laravel

Projeto do minicurso de Laravel (maio de 2026).

## O que tem

- CRUD de filmes com Livewire e TallStackUI: listar, criar, editar e excluir (`/filmes`).
- Lista de usuários (`/users`).
- Login e cadastro do Jetstream.

## Tecnologias

- Laravel 12, Jetstream e Livewire 3
- TallStackUI e Tailwind CSS
- MySQL

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
# crie o banco `minicurso` no MySQL e confira os dados de acesso no .env
php artisan migrate
npm install
npm run dev
php artisan serve
```
