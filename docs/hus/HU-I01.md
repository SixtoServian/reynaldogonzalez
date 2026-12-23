# HU-I01 · Repositorio público/privado y CI

**Épica:** Infraestructura, CI y seguridad  
**Prioridad:** M · **Release:** v1  
**Estado:** En revisión — workflow creado; falta ver el primer run verde en GitHub Actions. `main` queda sin branch protection por decisión (GitHub Free; ver ADR-003).  
**Última actualización:** 2026-12-22

## Como

Equipo técnico.

## Quiero

Un repositorio privado con integración continua que valide cada cambio.

## Para

Asegurar que cada PR pase tests, estilo y auditoría de dependencias antes de integrarse.

## Contexto

- Repositorio privado: `SixtoServian/reynaldogonzalez`.
- El cliente no tiene acceso al repo; solo ve el producto.
- Stack: Laravel 13 + PHP 8.5 + Blade + Tailwind 4 + Vite; SQLite para tests y PostgreSQL 18 en producción.
- El 2026-12-22 se detectó que `composer.lock` tenía 29 avisos de seguridad en 8 paquetes. Se actualizó el lockfile y `composer audit` quedó limpio.

## Criterios de aceptación

- [x] Repositorio privado en GitHub.
- [x] `.github/workflows/ci.yml` corre en push a `main`/`develop` y en pull requests.
- [x] CI instala PHP 8.5, Node 22 y las dependencias bloqueadas por `composer.lock` y `package-lock.json`.
- [x] CI ejecuta tests del proyecto con SQLite, Pint y `composer audit`.
- [x] CI compila los assets con Vite.
- [x] CI hace un smoke test de migraciones contra PostgreSQL 18.
- [ ] El primer run del workflow en GitHub Actions queda verde.
- [x] Decisión (2026-12-22): se continúa con GitHub Free; **no se activa branch protection** en `main`. El control es por proceso (ramas, PR, CI y revisión). Ver [ADR-003](../06-adr-003-github-free.md).
- [x] Secrets fuera del repo; `.env.example` se mantiene documentado.
- [x] `.ref-prof` (perfil de navegador con cookies/credenciales) fue eliminado del árbol y del historial; se agregó a `.gitignore`.

## Evidencia

- Workflow: [`.github/workflows/ci.yml`](../../.github/workflows/ci.yml).
- Lockfiles actualizados: `composer.lock` y `package-lock.json`.
- Local: `php artisan test` (2 tests), Pint, `composer audit`, `npm ci` y `npm run build` pasan.
- Los secretos de CD no están en el repo.
- Decisión de plan: [ADR-003](../06-adr-003-github-free.md).

## Pendiente / fuera de alcance

- Branch protection no disponible en GitHub Free para repos privados; si el proyecto lo exige, revisar el pasaje a un plan pago.
- Tests de aplicación contra PostgreSQL cuando existan modelos y migraciones funcionales; por ahora el CI hace un smoke test de migraciones.
- La versión exacta de PHP de producción (8.5.4 en el servidor por paquete de Ubuntu) se monitorea con las actualizaciones del sistema; el estándar local es 8.5.13.
