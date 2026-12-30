# Campus de Vóley Reynaldo González — Club Independencia Star

**Cliente:** Campus de Vóley Reynaldo González / Club Independencia Star
**Estado:** sitio y panel implementados. Staging activo en https://cis-for.sytes.net; producción desplegada en https://reynaldogonzalez.com.ar, pendiente de carga de cuentas y contenido.
**Prototipo vigente:** v2.1
**Backlog vigente:** v0.3 (24 HUs; Opción B)
**SOW:** v0.4 — pago recibido; versión para imprimir y completar a mano.
**MER:** v0.2 — normalización y medios aplicados.
**Tipo de repositorio:** interno de la empresa. El cliente accede al producto, no a este repositorio.
**Sitio:** https://reynaldogonzalez.com.ar (app Laravel en producción; contenido inicial pendiente)
**Producción:** `main`
**Integración/staging:** `develop`
**Última actualización:** 2026-12-30

---

## 1. Qué es

Sitio web del **Campus de Vóley Reynaldo González** y de su sección **Club Independencia Star (CIS)**. El campus es la marca principal; el CIS es el club de vóley dentro del campus, con equipos, agenda, actualidad, estadísticas y contacto.

El proyecto incluye:

- Sitio público del campus y página del Club Independencia Star.
- Panel de administración con dos cuentas para el cliente.
- Gestión de actividades, eventos, publicaciones, agenda, equipos, estadísticas, publicidad, contacto, CV y redes.
- Protección contra inyección SQL, auditoría de acciones y backups del servidor (falta backup offsite).
- Dos cuentas de administrador y capacidad prevista de hasta **1.000 visitantes por mes**; sin registro de visitantes. Si el tráfico crece, se escala el servidor.

No incluye (por ahora):

- Inscripción online al club (es presencial).
- Formulario de preinscripción a cursos sin aprobación expresa.
- Pagos online, app móvil, multi-club.
- El staging/CI se hace en el Proxmox casero; producción en el Cloud Server DonWeb.

## 2. Stack

- Laravel 13.49 / PHP 8.5 en producción (servidor 8.5.4, local 8.5.13).
- Blade + Tailwind CSS 4 + Vite.
- Base de datos local con SQLite; producción **PostgreSQL 18** (no MySQL/MariaDB).
- Nginx + PHP-FPM.
- Repositorio GitHub privado.
- CI con GitHub Actions: PHP 8.5, Node 22, tests SQLite, migraciones PostgreSQL 18, Pint, `composer audit` y build de Vite.
- CD de staging con GitHub Actions hacia `cis-for.sytes.net` (secret `PROTO_SSH_KEY`); los assets se compilan en CI.
- CD de producción activo con GitHub Actions hacia `reynaldogonzalez.com.ar` (secret `PROD_SSH_KEY`); gateado por CI en verde en `main` y también ejecutable manualmente.

## 3. Documentación

- [`docs/04-backlog-hus.md`](docs/04-backlog-hus.md) — HUs, criterios de aceptación y decisiones.
- [`docs/hus/`](docs/hus/README.md) — HUs en ejecución y cierre (I-01 CI, I-02 staging/CD, I-04 manual/traspaso).
- [`docs/06-adr-003-github-free.md`](docs/06-adr-003-github-free.md) — decisión de seguir con GitHub Free sin branch protection.
- [`docs/08-sow-borrador.md`](docs/08-sow-borrador.md) — SOW v0.4 para imprimir y completar a mano.
- [`docs/09-mer.md`](docs/09-mer.md) — MER y diccionario de datos v0.2.
- [`docs/10-manual-usuario.md`](docs/10-manual-usuario.md) — manual de usuario del panel; también disponible en [`PDF`](docs/10-manual-usuario.pdf).
- [`docs/05-ficha-datos-cliente.md`](docs/05-ficha-datos-cliente.md) — datos que debe completar el cliente.
- [`docs/01-brief-cliente.md`](docs/01-brief-cliente.md) — brief.
- [`docs/00-fase-0-entrevista.md`](docs/00-fase-0-entrevista.md) — descubrimiento.
- [`docs/02-insumo-secretario.md`](docs/02-insumo-secretario.md) — pedidos iniciales.
- [`docs/03-entrevista-presupuesto.md`](docs/03-entrevista-presupuesto.md) — entrevista y presupuesto.
- [`docs/06-adr-001-infraestructura-vm.md`](docs/06-adr-001-infraestructura-vm.md) — ADR de infraestructura.
- [`docs/06-adr-002-cloud-server-inicial.md`](docs/06-adr-002-cloud-server-inicial.md) — decisión de arranque en Cloud Server 2 vCPU / 2 GB / 20 GB.
- [`docs/07-auditoria-proxmox-casero.md`](docs/07-auditoria-proxmox-casero.md) — auditoría del servidor casero.
- [`docs/prototipo/`](docs/prototipo/) — prototipos y registro de versiones.
- [`docs/sop/README.md`](docs/sop/README.md) — SOP interno de la empresa (no compartir con el cliente).

**Dominio:** `reynaldogonzalez.com.ar` → A `201.32.138.220`; CNAME `www`; NS `ns3.hostmar.com` / `ns4.hostmar.com`. El correo no está incluido; se cotiza aparte.

## 4. Cómo levantar el proyecto

### Requisitos

- PHP 8.4 o superior.
- Composer.
- Node.js y npm.
- SQLite (por defecto) o PostgreSQL 18+.

### Instalación

```bash
git clone git@github.com:SixtoServian/reynaldogonzalez.git
cd reynaldogonzalez
cp .env.example .env
composer install
npm install
php artisan key:generate
# Ajustar .env según la base de datos local
php artisan migrate --seed
npm run build
```

### Correr

```bash
php artisan serve
npm run dev
```

### Tests y calidad

```bash
php artisan test
./vendor/bin/pint --test
composer audit
```

## 5. Servidor actual

- **Cloud Server DonWeb:** 2 vCPU / 2 GB RAM / 20 GB, IP `201.32.138.220`, SSH puerto `5128`.
- **Sistema:** Ubuntu 26.04.1 LTS, kernel 7.0.0-48, swap 2 GB.
- **Stack:** Nginx 1.28.3, PHP 8.5.4, PostgreSQL 18.7, Composer 2.9.5, Certbot.
- **Base de datos:** `campusvoley`; credenciales en `/root/campusvoley-db.env` (600), fuera del repo.
- **Seguridad:** root solo con llave; contraseña SSH deshabilitada; UFW; fail2ban; Postfix deshabilitado.
- **Dominio:** `reynaldogonzalez.com.ar` y `www` con HTTPS y renovación automática.
- **Usuario de deploy:** `deploy` (con llave); escribe en `/var/www/reynaldogonzalez`.
- **App de producción:** desplegada en `/var/www/reynaldogonzalez`; las cuentas de administrador y el contenido inicial están pendientes.
- **Staging:** `https://cis-for.sytes.net` (VM del Proxmox casero; app Laravel con PostgreSQL 18 y usuario de CD `deployproto`). El prototipo estático está archivado en `docs/prototipo/`.

## 6. Estado del proyecto

- Descubrimiento y brief: completos.
- Prototipo: v2.1 aprobado por el cliente.
- Backlog: v0.3. Opción B: v1 con Estadísticas; cursos/planilla en v1.1.
- MER: v0.2 (4NF y política de medios aplicadas). ADR: cerrados. SOW: v0.4 para imprimir y firmar.
- Repositorio: inicializado.
- CI: workflow `.github/workflows/ci.yml` activo y en verde (runs #1 y #2).
- CD de staging: workflow `.github/workflows/deploy-staging.yml`; app Laravel desplegada en `cis-for.sytes.net`.
- CD de producción: workflow `.github/workflows/deploy-production.yml` activo; primer deploy ejecutado.
- Servidor de producción: configurado y con HTTPS; entorno, permisos y límites PHP aplicados.
- Aplicación Laravel: desplegada en producción; cuentas de administrador, contenido inicial, backups offsite y monitoreo pendientes.

## 7. Seguridad

- No commitear `.env`, bases de datos locales, llaves, backups, credenciales ni perfiles de navegador (cookies/sesiones).
- El perfil `.ref-prof` que se había subido por error fue eliminado del árbol y de todo el historial; se agregó a `.gitignore`. Si ese navegador tenía sesiones abiertas, conviene rotar sus contraseñas.
- **GitHub Free:** `main` no tiene branch protection técnica; el equipo debe trabajar con ramas y PR. El CI corre, pero no bloquea un push directo. Ver [ADR-003](docs/06-adr-003-github-free.md).
- El cliente no recibe root; recibe dos cuentas de administrador del panel.
- No hay formularios públicos sin aprobación, antispam y análisis de privacidad.
- La seguridad se revisa en cada PR (SQL injection, XSS, CSRF, archivos, permisos, rate limit).
- Las credenciales van por gestor de contraseñas; nunca por chat ni por este repositorio.

## 8. Cómo contribuir

### Ramas

- `main`: producción. Solo recibe releases/merges revisados desde `develop`; no se pushea directo.
- `develop`: integración y staging. Base de las ramas de trabajo; el CI corre acá.
- `feat/HU-XXX-descripcion`, `fix/...`, `chore/...`: ramas cortas creadas desde `develop`.
- El CD de staging se dispara desde `develop`; `main` queda para la versión estable y el deploy de producción.
- GitHub Free no bloquea push directo a `main` (decisión ADR-003). El cumplimiento del flujo es acordado; no usar el permiso de escritura para saltearlo.

### Pasos

1. Leer el SOP, el backlog y la HU.
2. Crear rama `feat/HU-XXX-descripcion`, `fix/...` o `chore/...` desde `develop`.
3. Implementar con tests.
4. Abrir PR usando la plantilla de la empresa, con base `develop`.
5. CI verde y revisión.
6. Actualizar documentación y HU.
7. Integrar en `develop`. El release a `main` se hace por PR desde `develop` cuando corresponde.

## 9. Contactos

- Cliente: Campus de Vóley Reynaldo González.
- Product Owner / técnico: SixtoServian.
- Repositorio: `https://github.com/SixtoServian/reynaldogonzalez`.
