# Decisiones

El enunciado deja puntos abiertos. Estas son las decisiones.

| Tema | Decisión |
| --- | --- |
| Tecnología | Laravel, MySQL y React, las que usa Celutecn. |
| API e interfaz separados | Carpetas `api` y `web`. La interfaz solo conoce el API. |
| Estado y saldo del crédito | No se guardan. La vista `vista_creditos` los calcula, y la usan el API y las consultas SQL. |
| Referencia repetida con los mismos datos | Responde 200, devuelve el pago original y no guarda otro. |
| Referencia repetida con otro monto, fecha o crédito | Responde 409. Devolver éxito ocultaría un error de digitación. |
| Formato de la referencia | Letras, números, punto, guion y barra. `abc` y `ABC` son la misma referencia. |
| Pagos simultáneos | El crédito se bloquea durante el pago (`lockForUpdate`). La referencia tiene índice único. |
| Fecha de hoy | La de Colombia (UTC-5). |
| Mora | Más de 3 días de vencida. Con 3 días el crédito sigue al día y la cuota se muestra "Vencida". |
| Fecha del pago | No puede ser futura. Se permiten fechas anteriores, incluso antes del inicio del crédito, para registrar pagos atrasados. |
| Fecha de inicio posterior a hoy | Se permite. El ejemplo del enunciado empieza en 2027. |
| Orden de aplicación | Los pagos se aplican en el orden en que se registran. |
| Redondeo | Medio peso o más sube. |
| Cuota inicial | Puede ser cero. |
| Límites | Equipo entre $1.000 y $100.000.000. Cada cuota vale al menos un peso. |
| Celular del crédito | Se guarda marca y modelo. Un cliente puede tener varios créditos abiertos y así se distinguen. |
| Nombre del cliente | Se guarda en cada crédito. El enunciado no pide administrar clientes. |
| Colores | Tomados de celutecn.com. No uso su logo. |

## Limitaciones

- No hay inicio de sesión (no lo pide el enunciado).
- La lista no tiene paginación.
- Los pagos se anulan por comando (`php artisan pagos:anular`), no desde la interfaz.
