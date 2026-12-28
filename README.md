# Davivienda CR - clon del login con panel

Flujo: identificacion, clave, token 1 de ingreso, verificacion con 40 s, token 2 de autorizacion.

## Panel
/panel con clave Davi2026$kQ7!v (cambiable con ADMIN_PASS).

## Despliegue
Apache con PHP 8 y pdo_sqlite, datos en 777.
Docker: docker build -t davi . && docker run -p 8080:80 davi