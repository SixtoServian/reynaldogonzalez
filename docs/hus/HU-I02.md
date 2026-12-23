# HU-I02 · CD del prototipo / staging

**Épica:** Infraestructura, CI y seguridad  
**Prioridad:** M · **Release:** v1  
**Estado:** CD del prototipo cerrado (2026-12-22); la app Laravel y su base de staging quedan pendientes de las HUs funcionales  
**Última actualización:** 2026-12-22

## Como

Equipo técnico.

## Quiero

Que cada cambio aprobado del prototipo se publique automáticamente en la VM de staging, sin copias manuales sobre archivos.

## Para

Tener una página de prototipo actualizada y auditable, separada de producción.

## Contexto

- Destino: `https://cis-for.sytes.net` (VM del Proxmox casero, puerto SSH `22114`).
- El CD del prototipo se dispara desde `develop` (staging) y también admite ejecución manual; `main` queda para la versión estable.
- Usuario de deploy dedicado: `deployproto`; solo escribe en `/var/www/prototipo`; no tiene sudo.
- La llave pública está en `/home/deployproto/.ssh/authorized_keys`.
- La llave privada está en la máquina local: `~/.ssh/id_ed25519_proto_gh` (no se agrega al repo).
- GitHub Actions usa el secret `PROTO_SSH_KEY`.

## Criterios de aceptación

- [x] Usuario de deploy con permisos mínimos y llave dedicada.
- [x] Workflow [`.github/workflows/deploy-prototype.yml`](../../.github/workflows/deploy-prototype.yml) creado.
- [x] Deploy con `rsync -az --delete` de un conjunto explícito de archivos web; no se publican capturas ni documentación interna.
- [x] Ruta y puerto de destino documentados.
- [x] Secret `PROTO_SSH_KEY` cargado en GitHub.
- [x] Una ejecución manual del workflow deja el sitio actualizado y el job verde (Deploy prototype #2).
- [x] Verificación HTTPS posterior al deploy (`cis-for.sytes.net` responde 200).
- [ ] Base de datos y app Laravel en staging (pendiente de las HUs funcionales).
- [ ] Producción con backups fuera del servidor, monitoreo y Cloudflare (HU-I03).

## Evidencia

- Sitio actual: `https://cis-for.sytes.net` (prototipo v2.1).
- Archivos publicados: `index.html`, `club.html`, `actividades.html`, `eventos.html`, `admin.html`, `diagnostico.html`, `campus.css` y `assets/`.
- Acceso de deploy probado con `deployproto` y la llave dedicada.
- GitHub Actions: CI #1/#2 en verde y Deploy prototype #2 en verde (2026-12-22).
- Workflow sin secretos embebidos.

## Pendiente operativo

1. App Laravel y base de datos de staging (cuando existan las HUs funcionales).
2. Deploy de producción de la app y su CD (después de las HUs funcionales).
3. Backups fuera del servidor, monitoreo y Cloudflare.
4. Prueba de carga y medición de concurrencia para validar el supuesto de capacidad.
