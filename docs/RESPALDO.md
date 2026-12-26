# Respaldo y restauración

## Respaldar

```
docker compose exec db sh /scripts/respaldar.sh
```

Crea un archivo en `respaldos/`. Usa `--single-transaction`, así obtiene una copia consistente sin detener los pagos.

## Restaurar

```
docker compose exec db sh /scripts/restaurar.sh cartera-AAAAMMDD-HHMMSS.sql
```

Restaura en `cartera_restaurada` y muestra número de créditos, pagos y saldo. Compara esas cifras con las de la base original.

Para reemplazar la base real, detén el API, respalda el estado actual y restaura sobre `cartera`:

```
docker compose stop api
docker compose exec db sh /scripts/respaldar.sh
docker compose exec db sh /scripts/restaurar.sh ARCHIVO.sql cartera
docker compose start api
```

## Sin Docker

```
mysqldump -u root -p --single-transaction --no-tablespaces --result-file=cartera.sql cartera
mysql -u root -p -e "CREATE DATABASE cartera_restaurada"
mysql -u root -p cartera_restaurada -e "source cartera.sql"
```

## Política propuesta para producción

- Un respaldo diario y copia fuera del servidor.
- Conservar 7 diarios, 4 semanales y 12 mensuales.
- Cifrar las copias, porque tienen cédulas y nombres.
- Activar el log binario para recuperar hasta un momento exacto.
- Probar la restauración una vez al mes.
