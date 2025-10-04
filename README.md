[//]: # (Add badges here)

# CS2 Game State SaaS

## Description

TODO

## Table of Contents

- [Technologies](#technologies)
- [Installation](#installation)
- [Testing](#testing)

## Technologies

- [PHP 8.4](https://www.php.net/)
- [Laravel 12.x](https://laravel.com/)
- [Vue 3.x](https://vuejs.org/)

## Installation

To use the commands below, you need the `sail` alias. You can put it in your `.bashrc` / `.zshrc` config file:

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```

1. Copy the file `.env.example` to `.env` and edit data inside: `cp .env.example .env`
2. Install the required dependencies with composer: `composer install`
3. Start the Laravel/Sail container: `sail up -d`
4. Run the migrations and seed the tables via: `sail artisan migrate:fresh --seed`
5. Install node modules: `npm install`
6. Run `sail npm run dev` to compile all CSS and JS files

## Testing

TODO
