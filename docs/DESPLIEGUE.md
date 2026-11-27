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

# 1. Registra como ya ejecutadas las 47 migraciones base (2026_11_26_*).
#    Se generaron desde esta misma estructura. Es solo una vez; sin este
#    paso, `migrate` intentaría crear tablas que ya existen.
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

### Si en el servidor no puedes correr `php artisan`

Ejecuta `database/sql/actualizacion_produccion.sql` en la base de producción,
por ejemplo en phpMyAdmin, en la pestaña SQL. Hace lo mismo que los pasos 1 y 2:

- Crea `notification_user`.
- Agrega el permiso "Eliminar compras".
- Registra las migraciones.

No borra ni modifica datos y se puede correr más de una vez.

Después borra el contenido de `storage/framework/cache/data` para refrescar la
caché de permisos.

El paso 3 (lotes de ventas viejas) depende de los datos de producción. Para
generarlo hace falta una copia de la base: se importa en local, se corre el
comando y se obtiene un segundo `.sql` solo con los `INSERT` de
`sale_product_lots`.

Los archivos compilados (`public/js`, `public/css`) ya vienen en el repo. Si
cambias algo de Vue o SCSS, recompila con **Node 16**:

```bash
nvm use 16
npm run prod
```

## Instalación nueva (base vacía)

1. En `.env` define el primer superadmin. Puedes borrarlo después de instalar:
   ```
   SUPERADMIN_EMAIL=tu@correo.com
   SUPERADMIN_PASSWORD=una-contraseña-segura
   ```
2. Corre:
   ```bash
   php artisan migrate --seed
   ```

Esto crea las 48 tablas con las migraciones de `database/migrations` (una por
tabla, más una de llaves foráneas) y carga los catálogos:
- roles, permisos y permisos por rol
- formas de pago
- menú del panel
- almacenes, tipos, medidas y acabados
- el superadmin

No se incluyen clientes, usuarios ni movimientos.

### Regenerar migraciones o seeders

Las migraciones base y los seeders de catálogos se generaron leyendo la base
real. Un cambio nuevo de estructura va en una **migración nueva**: no se
editan las de `2026_11_26_*`, porque producción ya las tiene registradas.

## Regla de negocio

Compra → lotes de materia prima → orden de producción (receta) → lote de
producto terminado → asignación a vendedor → el vendedor vende solo de su
asignación y solo a sus clientes.

- **Admin y superadmin pueden hacer todo.**
- **Vendedor:**
  - Ve y edita solo sus clientes, su cobranza y su inventario asignado.
  - No define precios preferenciales ni crédito, no autoriza crédito y no reasigna clientes.
  - No se asigna inventario ni cierra asignaciones.
- **Eliminar es posible solo si nada de la cadena se usó todavía:**
  - Una compra, si sus lotes no entraron a producción.
  - Una orden de producción, si su lote no se asignó ni vendió. Regresa la materia prima a sus lotes y la orden queda "Cancelada".
  - Una venta, si no tiene abonos en cobranza. Regresa el producto al vendedor.
- **Producción:**
  - Valida que alcance la materia prima de todas las recetas y después descuenta por FIFO.
  - Registra cada lote consumido en `raw_material_movements` y consume una sola vez.
  - Si ya consumió, ya no se le cambian recetas ni cantidades. Una orden finalizada no cambia de estado.
- **Órdenes que ya estaban en Producción o Finalizadas antes de este cambio:** no tienen registro de lotes consumidos, así que no se pueden eliminar automáticamente.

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
