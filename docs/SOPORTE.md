# Caso: "Registré un pago y el sistema lo muestra dos veces"

## 1. Responder y contener

Pido la cédula, el monto, la hora y el recibo. Le indico que no registre ni borre nada mientras reviso.

## 2. Verificar en la base

```sql
SELECT p.id, p.referencia, p.monto, p.fecha_pago, p.creado_en, c.id AS credito
FROM pagos p JOIN creditos c ON c.id = p.credito_id
WHERE c.cedula = 'CEDULA'
ORDER BY p.creado_en;
```

## 3. Diagnosticar

| Lo que veo | Causa probable | Qué hago |
| --- | --- | --- |
| Una sola fila | Problema de visualización | Reviso la respuesta del API y la pantalla. Recargo. No toco datos. |
| Dos filas con referencias distintas, mismo monto | El pago se digitó dos veces | Confirmo con recibos y cierre de caja. Pueden ser dos pagos reales. |
| Dos filas con la misma referencia | La base no lo permite (índice único) | Verifico el índice y que la aplicación apunte a la base correcta. |
| Una fila en cada uno de dos créditos | Se registró en el crédito equivocado | Confirmo cuál es el correcto. |

## 4. Corregir

Solo con la confirmación del responsable de caja:

1. Respaldo la base (ver RESPALDO.md).
2. Anulo el pago repetido con su referencia y el motivo:

   ```
   docker compose exec api php artisan pagos:anular REFERENCIA "Pago registrado dos veces por la cajera"
   ```

   Sin Docker: el mismo `php artisan pagos:anular` desde la carpeta `api`.
3. Verifico saldo y cuotas con la cajera.

El comando guarda el pago en `pagos_anulados`, devuelve el valor a las cuotas y solo actúa sobre el último pago del crédito. Si hubo pagos posteriores, los anulo en orden inverso y vuelvo a registrar los correctos. Un pago ya anulado libera su referencia.

## 5. Cerrar y prevenir

- Explico a la cajera qué pasó y qué se corrigió.
- Documento el caso.
- Mejora propuesta: avisar antes de guardar si hay un pago del mismo monto y fecha en el crédito. Otra: que el sistema de caja genere la referencia.
