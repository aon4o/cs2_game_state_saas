[//]: # (Add badges here)

# CS2 Game State SaaS

## Description

TODO

## Table of Contents

- [Technologies](#technologies)
- [Links](#links)
- [Installation](#installation)
- [Testing](#testing)

## Technologies

- [PHP 8.4](https://www.php.net/)
- [Laravel 12.x](https://laravel.com/)
- [Vue 3.x](https://vuejs.org/)

## Links

- [CS2 Game State Integration Docs](https://developer.valvesoftware.com/wiki/Counter-Strike:_Global_Offensive_Game_State_Integration)
- [Data Types](https://github.com/Morabotti/csgo-gsi-types/blob/master/index.d.ts)
- [Steam Dev - API](https://steamcommunity.com/dev)
- [Steam Auth Provider](https://socialiteproviders.com/Steam/#add-configuration-to-config-services-php)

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

## Testing && Linting

```bash
composer test           // runs all tests in parallel mode
composer test:unit      // runs only unit tests
composer test:feat      // runs only feature tests
composer test:arch      // runs only architecture tests

composer types          // runs type check tests

composer lint           // runs PHP code linting
composer lint:test      // only displays linting errors

composer refactor       // runs Rector to fix code smells
composer refactor:test  // only displays Rector suggestions
```
