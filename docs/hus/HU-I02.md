# HU-I02 · CD de staging

**Épica:** Infraestructura, CI y seguridad
**Prioridad:** M · **Release:** v1
**Estado:** staging de la app Laravel activo en `cis-for.sytes.net`; producción preparada para el primer deploy, pendiente de secret y publicación
**Última actualización:** 2026-12-29

## Como

Equipo técnico.

## Quiero

Que cada cambio aprobado de la app se publique automáticamente en la VM de staging, sin copias manuales sobre archivos.

## Para

Tener el entorno de staging actualizado y auditable, separado de producción.

## Contexto

- Destino: `https://cis-for.sytes.net` (VM del Proxmox casero, puerto SSH `22114`).
- El CD de staging se dispara desde `develop` y también admite ejecución manual; `main` queda para la versión estable y producción.
- Usuario de deploy dedicado: `deployproto`; escribe en `/var/www/cis-for`; no tiene sudo.
- El prototipo estático que se publicaba en esa VM quedó archivado en `docs/prototipo/`; el dominio sirve la app Laravel.
- La llave pública está en `/home/deployproto/.ssh/authorized_keys`.
- La llave privada está en la máquina local: `~/.ssh/id_ed25519_proto_gh` (no se agrega al repo).
- GitHub Actions usa el secret `PROTO_SSH_KEY`.
- Producción: `https://reynaldogonzalez.com.ar`, SSH `5128`, usuario `deploy`, app en `/var/www/reynaldogonzalez`; el workflow de producción está gateado por CI en verde sobre `main` y admite ejecución manual. Usa el secret `PROD_SSH_KEY`.
- El entorno de producción ya tiene `.env`, permisos, directorios de storage y límites PHP; la aplicación todavía no fue publicada.

## Criterios de aceptación

- [x] Usuario de deploy con permisos mínimos y llave dedicada.
- [x] Workflow [`.github/workflows/deploy-staging.yml`](../../.github/workflows/deploy-staging.yml) creado; reemplaza al CD del prototipo.
- [x] Deploy con `rsync -az --delete` de un conjunto explícito de archivos web; no se publican capturas ni documentación interna.
- [x] Ruta y puerto de destino documentados.
- [x] Secret `PROTO_SSH_KEY` cargado en GitHub.
- [x] Primera ejecución en GitHub Actions del workflow de staging verificada.
- [x] Verificación HTTPS posterior al deploy (`cis-for.sytes.net` responde 200).
- [x] Base de datos y app Laravel en staging (`cis-for.sytes.net`, PostgreSQL 18).
- [x] Workflow de producción creado y entorno de producción preparado.
- [ ] Secret `PROD_SSH_KEY` cargado y primer deploy de producción ejecutado.
- [ ] Producción con backups fuera del servidor, monitoreo y Cloudflare (HU-I03).

## Evidencia

- Sitio actual: `https://cis-for.sytes.net` (app Laravel en staging, PostgreSQL 18).
- App en `/var/www/cis-for`; base `campusvoley_staging`.
- Acceso de deploy probado con `deployproto` y la llave dedicada; deploy manual de la app verificado.
- Workflow sin secretos embebidos.

## Pendiente operativo

1. Cargar `PROD_SSH_KEY`, mergear a `main` y ejecutar el primer deploy de producción.
2. Crear las dos cuentas de administrador de producción y cargar el contenido inicial.
3. Backups fuera del servidor, monitoreo y Cloudflare.
4. Prueba de carga y medición de concurrencia para validar el supuesto de capacidad.
