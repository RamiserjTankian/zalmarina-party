# Zal Marina

Sitio y panel administrativo de Zal Marina sobre Laravel 12, Filament 4 y MySQL.

## Entornos

Este proyecto se opera con dos entornos separados:

- `production`: `https://zalmarina.party`
- `sandbox`: `https://sandbox.zalmarina.party`

Cada entorno debe tener:

- Su propio directorio de despliegue.
- Su propio archivo `.env`.
- Su propia base de datos y usuario MySQL.
- Su propio `APP_URL`, cookies y prefijo de Redis.
- Credenciales seguras para evitar cobros o envíos reales desde sandbox.

## Despliegue actual

- Producción: `/var/www/zalmarina-party`
- Sandbox: `/var/www/sandbox-zalmarina-party`

## Flujo recomendado

1. Trabajar y validar cambios en `sandbox.zalmarina.party`.
2. Versionar cambios en Git.
3. Desplegar a producción solo cuando el cambio ya esté validado.

## Variables de entorno

Usa:

- `.env.example` para una base genérica.
- `.env.sandbox.example` como plantilla de sandbox.

Puntos críticos para sandbox:

- `APP_ENV=sandbox`
- `APP_URL=https://sandbox.zalmarina.party`
- Base de datos y usuario exclusivos
- `SESSION_DOMAIN=sandbox.zalmarina.party`
- `REDIS_PREFIX=zal-marina-sandbox-database-`
- `MERCADOPAGO_SANDBOX=true`
- Mail y mensajería apuntando a credenciales de prueba o deshabilitadas

## Comandos útiles

```bash
composer install
php artisan key:generate
php artisan migrate --force
npm install
npm run build
```

Para validar el proyecto:

```bash
php artisan about
php artisan test
```
