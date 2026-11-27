# Despliegue de la rama `mejoras-seguridad-inventario`

## Antes de empezar

1. Respalda la base de producción, por ejemplo con `mysqldump`.
2. En el `.env` del servidor confirma que tenga:
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

## Pasos (una sola vez)

```bash
git pull
composer install --no-dev --optimize-autoloader

# 1. Marca la base existente como base del esquema. Es solo una vez.
#    Sin este paso, `migrate` intentaría crear tablas que ya existen.
php artisan simonel:baseline

# 2. Migraciones nuevas: tabla notification_user y permiso delete.purchase.
php artisan migrate --force

# 3. Lotes de las ventas viejas. Primero revisa lo que va a hacer:
php artisan simonel:backfill-sale-lots
#    y si se ve bien, guárdalo:
php artisan simonel:backfill-sale-lots --apply

# 4. Limpia cachés (incluye la caché de permisos)
php artisan optimize:clear
```

Los archivos compilados (`public/js`, `public/css`) ya vienen en el repo. Si
cambias algo de Vue o SCSS, recompila con **Node 16**:

```bash
nvm use 16
npm run prod
```

## Instalación nueva (base vacía)

```bash
php artisan migrate --seed
```

Esto carga la estructura de `database/schema/mysql-schema.dump`, corre las
migraciones nuevas e inserta los catálogos con `CatalogsSeeder`: roles,
permisos, menú y formas de pago. Después hay que crear el primer usuario
superadmin a mano.

## Cambios de comportamiento que debe conocer el equipo

- **Cambiar de rol:** solo un superadmin puede hacerlo. El cambio dura la sesión y al cerrar sesión regresa a superadmin.
- **Permisos:**
  - Ventas: ver, crear, editar y eliminar usan cada uno su propio permiso.
  - Un vendedor solo puede editar o eliminar sus propias ventas.
  - Reportes y proyecciones piden "Ver estadísticas".
  - Eliminar compras pide el permiso nuevo "Eliminar compras".
- **Ventas:**
  - El precio lo calcula el servidor: el precio preferencial del cliente o el `costo_venta` del producto.
  - Para editar o eliminar una venta, el inventario de vendedor de ese día tiene que seguir abierto.
  - No se puede eliminar una venta que ya tiene abonos en cobranza.
- **Compras:** no se puede eliminar una compra, ni quitarle un renglón, si producción ya usó sus lotes.
- **Notificaciones:** marcarlas como leídas solo afecta a quien las marca.

## Pruebas

```bash
php vendor/bin/phpunit
```

Corren contra la base de `.env` y cada prueba se revierte al terminar. No dejan
datos, pero **no las corras contra producción**.
