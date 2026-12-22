# README del proyecto — <nombre>

**Cliente:** ____________________________________________________  
**Estado:** Descubrimiento / Documentación / Desarrollo / QA / Producción / Mantenimiento  
**Última actualización:** __________  
**Responsable:** ________________________________________________  
**Repositorio:** _________________________________________________  
**Staging:** _____________________________________________________  
**Producción:** __________________________________________________

> Este README debe permitir que una persona nueva entienda el proyecto y lo levante en menos de 30 minutos.  
> No incluir contraseñas, tokens, costos internos ni datos personales de clientes. Los enlaces a `docs/sop/` son documentación interna: no compartir esa carpeta con el cliente.

---

## 1. Qué es

<Explicar en 2–4 párrafos: problema, usuarios, solución, alcance. Enlazar brief y prototipo.>

## 2. Estado actual

- Etapa: ______________________________________________________
- Última release: ______________________________________________
- Próximo hito: ________________________________________________
- Pendientes conocidos: ________________________________________
- Riesgos: _____________________________________________________
- Fecha estimada de lanzamiento: _______________________________

## 3. Usuarios y roles

| Rol | Quién | Permisos |
|---|---|---|
| Visitante | Público | Solo lectura |
| Administrador | <cliente> | Panel de contenido |
| Técnico | <dev> | Servidor, backups, configuración |

- ¿El cliente recibe root? Sí / No: __________
- ¿Cuántas cuentas de administrador? __________
- ¿Hay registro público? Sí / No: __________

## 4. Stack

- PHP: __________
- Laravel: __________
- Base de datos: __________
- Frontend: Blade / Tailwind / Vite
- Servidor: Nginx / PHP-FPM
- Tests: Pest / PHPUnit
- CI/CD: GitHub Actions
- Hosting: __________
- Correo: __________
- Otros servicios: __________

## 5. Cómo levantar el proyecto

### Requisitos

- PHP ______
- Composer ______
- Node ______ / npm ______
- Base de datos ______
- Git

### Instalación

```bash
git clone <url>
cd <proyecto>
cp .env.example .env
composer install
npm install
php artisan key:generate
# configurar base de datos y demás variables en .env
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
npm audit
```

## 6. Variables de entorno

Listar solo los nombres y para qué sirven. **Nunca valores reales.**

| Variable | Uso | Ejemplo/valor de desarrollo |
|---|---|---|
| `APP_NAME` | Nombre | `<proyecto>` |
| `APP_URL` | URL base | `http://localhost:8000` |
| `DB_*` | Base de datos | <...> |
| `MAIL_*` | Correo saliente | <...> |
| `QUEUE_CONNECTION` | Colas | `database` |
| `SESSION_DRIVER` | Sesiones | `database` |
| <...> | | |

## 7. Documentación

- SOP de la empresa: `docs/sop/README.md` (interno).
- Brief: `docs/01-brief-cliente.md`.
- Backlog: `docs/04-backlog-hus.md` o `docs/hus/README.md`.
- MER/diccionario: `docs/04-mer.md`.
- ADR: `docs/05-adr/`.
- SOW: `docs/06-sow.md`.
- Plan de pruebas: `docs/07-plan-de-pruebas.md`.
- Plan de despliegue: `docs/08-plan-de-despliegue.md`.
- Manual de usuario: `docs/09-manual-usuario.md`.
- Manual técnico: `docs/10-manual-tecnico.md`.
- Prototipo: `docs/prototipo/`.

## 8. Arquitectura

- Diagrama o descripción de capas.
- Rutas principales.
- Servicios/jobs/colas.
- Integraciones externas.
- ADR relevantes.

## 9. Estructura de carpetas

```text
app/            # código
database/       # migraciones, seeders, factories
docs/           # documentación
resources/      # vistas, CSS, JS
routes/         # rutas
tests/          # tests
```

## 10. Accesos y seguridad

- No hay credenciales en este documento.
- Accesos por gestor de contraseñas y 2FA.
- Producción solo con autorización.
- No usar datos reales en local/staging.
- Contacto de seguridad: __________.

## 11. Cómo contribuir

1. Leer el SOP y la HU.
2. Crear rama `feat/HU-XXX-descripcion` o `fix/...`.
3. Implementar con tests.
4. Abrir PR con [plantilla de PR](docs/sop/07-PR.md).
5. CI verde y revisión.
6. Actualizar documentación/HU.
7. Integrar.

## 12. Deploy y backups

- Staging: <URL>
- Producción: <URL>
- Procedimiento: `docs/08-plan-de-despliegue.md`
- Backup: frecuencia, retención, destino, restauración.
- Rollback: <...>

## 13. Pendientes y deuda técnica

- ...

## 14. Contactos

| Rol | Nombre | Contacto |
|---|---|---|
| Cliente | | |
| Product Owner | | |
| Líder técnico | | |
| Referente | | |
