# Cómo lo resolví

Usé inteligencia artificial (Claude).

## Organización

1. Le entregué el enunciado y Claude generó una primera versión con NestJS, que es lo que conozco.
2. Sobre esa versión decidí guardar el celular de cada crédito, buscar los pagos por cédula, tener una vista por sección y permitir pagos con fecha anterior.
3. Decidí rehacer el proyecto con Laravel, MySQL y React, las tecnologías de Celutecn. Conservé las decisiones de la primera versión.
4. Claude generó el código, las pruebas y los documentos de esta versión.
5. Claude ejecutó las pruebas contra MySQL 8.0 y revisó la interfaz en un navegador.

## Mi revisión

Cloné el repositorio, revisé el código en VS Code y ejecuté el proyecto con Docker en mi computador.

Estudié los archivos que participan en el registro de un pago, con una guía que preparó Claude. Seguí el recorrido completo: la pantalla `RegistrarPago.jsx`, `api.js`, la ruta en `routes/api.php`, la validación en `RegistrarPagoRequest`, `PagoController`, `PagoService`, `ReglasCredito` y las migraciones de las tablas y la vista.

En la aplicación probé estos casos y revisé la respuesta de cada uno:

- Registrar un pago con una referencia que ya existe, para comprobar que la referencia es única.
- Registrar un pago que supera el saldo, incluso por un peso.
- Buscar una cédula que no tiene créditos.
