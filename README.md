# Mini cartera de créditos

API REST en Laravel 13, base de datos MySQL 8 e interfaz web en React 19.

## Ejecutar con Docker

1. Copia `.env.example` como `.env` y cambia las claves.
2. `docker compose up -d --build`
3. Carga los datos de ejemplo: `docker compose exec api php artisan db:seed --force`
4. Abre http://localhost:8080

El API crea las tablas al iniciar. Para empezar de cero (borra los datos): `docker compose down -v`.

## Ejecutar sin Docker

Necesitas PHP 8.3 o superior con `pdo_mysql`, Composer, Node 22 y MySQL 8.

En MySQL, crea las bases y el usuario:

```sql
CREATE DATABASE cartera;
CREATE DATABASE cartera_test;
CREATE USER 'cartera'@'localhost' IDENTIFIED BY 'tu_clave';
GRANT ALL ON cartera.* TO 'cartera'@'localhost';
GRANT ALL ON cartera_test.* TO 'cartera'@'localhost';
```

En una terminal, el API. Después de copiar el `.env`, escribe tu clave en `DB_PASSWORD`:

```
cd api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

En otra terminal, la interfaz:

```
cd web
npm ci
npm run dev
```

Abre http://localhost:5173

## Pruebas

```
cd api
php artisan test
```

Usan siempre la base `cartera_test`, que se borra en cada ejecución. Cubren el ejemplo del enunciado y las reglas R1 a R9.

## API

| Método | Ruta | Uso |
| --- | --- | --- |
| POST | /api/creditos | Crear: cedula, nombre, equipo, valor_equipo, cuota_inicial, numero_cuotas, fecha_inicio |
| GET | /api/creditos?cedula=1000 | Listar y buscar por el inicio de la cédula |
| GET | /api/creditos?activos=1&cedula=1000000004 | Créditos con saldo de una cédula completa |
| GET | /api/creditos/{id} | Crédito, plan de cuotas y pagos |
| POST | /api/creditos/{id}/pagos | Registrar pago: monto, fecha_pago, referencia |

Errores: 404 no existe, 409 la referencia se usó en otro pago, 422 dato inválido o pago mayor que el saldo.

Ejemplo:

```
curl -X POST http://localhost:8000/api/creditos -H "Content-Type: application/json" -d '{"cedula":"1000000099","nombre":"Cliente de Prueba","equipo":"Samsung Galaxy A16","valor_equipo":1200000,"cuota_inicial":200000,"numero_cuotas":6,"fecha_inicio":"2027-01-31"}'
```

## Dónde está cada cosa

| Punto | Archivo |
| --- | --- |
| Cálculos (R2 a R5) | api/app/Services/ReglasCredito.php |
| Crear, listar y ver (A1 a A3) | api/app/Services/CreditoService.php |
| Registrar pagos (A4, R5 a R7) | api/app/Services/PagoService.php |
| Validaciones (R9) | api/app/Http/Requests/ |
| Tablas (R1, R7) y vista de saldo y estado (R8) | api/database/migrations/ |
| Datos de ejemplo (B1) | api/database/seeders/DatabaseSeeder.php |
| Consultas SQL (B2) | db/consultas.sql |
| Interfaz | web/src/ |

## Documentos

- [Decisiones](docs/DECISIONES.md)
- [Respaldo y restauración (B3)](docs/RESPALDO.md)
- [Caso de soporte (B4)](docs/SOPORTE.md)
- [Cómo lo resolví](docs/COMO-LO-HICE.md)
