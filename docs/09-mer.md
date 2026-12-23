# MER y diccionario de datos — Campus de Vóley Reynaldo González / Club Independencia Star

**Versión:** 0.1 — borrador para revisión  
**Fecha:** 2026-12-23  
**Estado:** Diseño propuesto; pendiente revisión y confirmación de decisiones abiertas  
**Base:** SOW v0.3 (Opción B), backlog v0.3, prototipo v2.1  
**Motor:** PostgreSQL 18 (producción) / SQLite para tests

---

## 1. Convenciones

- Tablas y columnas en inglés; interfaz y contenidos en español.
- Todas las tablas de negocio llevan `id` (bigint), `created_at` y `updated_at` salvo indicación.
- **No se borran datos desde el panel**: se usa baja lógica con `is_active = false` o un estado equivalente. Las referencias históricas se conservan.
- Las imágenes y archivos subidos se guardan en almacenamiento local fuera del webroot y se referencian por `media_id`. **Actualidad no usa `media_id`**: sus fotos/videos son enlaces/embeds externos.
- Las unicidades, índices y reglas de negocio se listan en la sección 5.
- El rol `admin` corresponde a las dos cuentas del cliente. El proveedor conserva acceso técnico al servidor; si se habilita un usuario de panel para el proveedor, se hará como `tecnico` y no reemplaza el acceso root.
- No hay registro público de visitantes, pagos, cuotas ni membresías en v1.

## 2. Diagrama entidad-relación

```mermaid
erDiagram
    USERS ||--o{ MEDIA : sube
    USERS ||--o{ ACTIVITIES : crea
    USERS ||--o{ EVENTS : crea
    USERS ||--o{ ADVERTISEMENTS : crea
    USERS ||--o{ POSTS : crea
    USERS ||--o{ TEAMS : crea
    USERS ||--o{ MATCHES : crea
    USERS ||--o{ AUDIT_LOGS : genera

    MEDIA ||--o{ SITE_SETTINGS : usado_en
    MEDIA ||--o{ ACTIVITIES : imagen
    MEDIA ||--o{ EVENTS : imagen
    MEDIA ||--o{ ADVERTISEMENTS : imagen
    MEDIA ||--o{ TEAMS : foto

    TEAMS ||--o{ PLAYERS : tiene
    TEAMS ||--o{ MATCHES : juega
    TEAMS ||--o{ TOURNAMENT_TEAM : participa

    TOURNAMENTS ||--o{ MATCHES : agrupa
    TOURNAMENTS ||--o{ TOURNAMENT_TEAM : incluye

    USERS {
      bigint id PK
      string name
      string email UK
      string role
      boolean is_active
    }
    MEDIA {
      bigint id PK
      string disk
      string path UK
      string mime
      bigint size
      bigint uploaded_by FK
    }
    SITE_SETTINGS {
      bigint id PK
      bigint campus_hero_logo_media_id FK
      bigint campus_hero_background_media_id FK
      bigint cis_hero_logo_media_id FK
      bigint cis_hero_shield_media_id FK
      bigint cis_hero_background_media_id FK
      bigint contact_owner_photo_media_id FK
      bigint contact_logo_media_id FK
      bigint contact_cv_media_id FK
    }
    ACTIVITIES {
      bigint id PK
      string title
      string type
      boolean is_active
      boolean is_featured_home
      tinyint home_order
      timestamp starts_at
    }
    EVENTS {
      bigint id PK
      string title
      timestamp starts_at
      boolean is_active
    }
    ADVERTISEMENTS {
      bigint id PK
      string title
      string link_url
      boolean is_active
    }
    POSTS {
      bigint id PK
      string title
      string provider
      string external_url
      timestamp published_at
      boolean is_active
    }
    TEAMS {
      bigint id PK
      string name
      boolean is_active
    }
    PLAYERS {
      bigint id PK
      bigint team_id FK
      string name
      boolean show_name
      boolean is_active
    }
    TOURNAMENTS {
      bigint id PK
      string name
      smallint year
      boolean is_current
    }
    MATCHES {
      bigint id PK
      bigint team_id FK
      bigint tournament_id FK
      string opponent
      timestamp played_at
      string status
      string result
    }
    TOURNAMENT_TEAM {
      bigint id PK
      bigint tournament_id FK
      bigint team_id FK
      smallint position
    }
    AUDIT_LOGS {
      bigint id PK
      bigint user_id FK
      string action
      string auditable_type
      bigint auditable_id
    }
```

## 3. Diccionario de entidades

### 3.1 `users`

Cuentas de administrador del panel. No hay registro público.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `name` | varchar(120) | No | Nombre visible |
| `email` | varchar(190) | No | Único; login |
| `password` | varchar(255) | No | Hash; nunca texto plano |
| `role` | varchar(20) | No | `admin` o `tecnico`; default `admin` |
| `is_active` | boolean | No | Default `true` |
| `last_login_at` | timestamp | Sí | Auditoría de acceso |
| `remember_token` | varchar(100) | Sí | Estándar Laravel |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** el cliente recibe dos cuentas `admin`. El path de login no es un control de seguridad; la seguridad real es contraseña fuerte, rate limiting, bloqueo y, si se aprueba, 2FA.

### 3.2 `media`

Archivos locales: imágenes de secciones, logos, fondos, fotos de equipos, publicidades, CV PDF. No se usa para publicaciones de Actualidad.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `disk` | varchar(30) | No | Disco de almacenamiento; default `local` |
| `path` | varchar(500) | No | Único; ruta relativa |
| `original_name` | varchar(255) | No | Nombre original saneado |
| `mime` | varchar(100) | No | Validado por MIME real |
| `size` | bigint | No | Bytes |
| `width` | int | Sí | Imágenes |
| `height` | int | Sí | Imágenes |
| `alt_text` | varchar(255) | Sí | Accesibilidad |
| `uploaded_by` | bigint FK `users.id` | Sí | Quién subió |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** las imágenes se validan por tipo, tamaño y dimensiones, y se re-encodean al subirlas. El PDF del CV se valida como PDF. No se permite HTML, SVG ejecutable ni archivos en rutas públicas sin control.

### 3.3 `site_settings`

Fila única (`id = 1`) con las imágenes configurables y datos de contacto. El panel actualiza esta fila y registra auditoría.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Fila única |
| `campus_hero_logo_media_id` | bigint FK `media.id` | Sí | Logo del hero Campus |
| `campus_hero_background_media_id` | bigint FK `media.id` | Sí | Fondo del hero Campus |
| `cis_hero_logo_media_id` | bigint FK `media.id` | Sí | Logo CIS |
| `cis_hero_shield_media_id` | bigint FK `media.id` | Sí | Escudo CIS |
| `cis_hero_background_media_id` | bigint FK `media.id` | Sí | Fondo hero CIS |
| `contact_owner_photo_media_id` | bigint FK `media.id` | Sí | Foto del dueño |
| `contact_logo_media_id` | bigint FK `media.id` | Sí | Logo en Contacto (puede coincidir con el del Campus) |
| `contact_cv_media_id` | bigint FK `media.id` | Sí | CV PDF |
| `owner_name` | varchar(120) | Sí | Nombre visible del dueño |
| `contact_email` | varchar(190) | Sí | A completar con el cliente |
| `contact_phone` | varchar(50) | Sí | A completar con el cliente |
| `contact_whatsapp` | varchar(50) | Sí | A completar con el cliente |
| `contact_address` | varchar(255) | Sí | A completar con el cliente |
| `contact_hours` | varchar(255) | Sí | Horario de atención |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** un solo registro. Los archivos referenciados no se borran si están en uso; al reemplazar una imagen se conserva el histórico de auditoría.

### 3.4 `social_links`

Redes sociales del campus/CIS; el admin las ordena y activa.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `platform` | varchar(30) | No | `facebook`, `instagram`, `youtube`, `whatsapp`, `otra` |
| `label` | varchar(80) | Sí | Texto visible |
| `url` | varchar(500) | No | URL validada |
| `sort_order` | smallint | No | Default 0 |
| `is_active` | boolean | No | Default `true` |
| `created_at` / `updated_at` | timestamp | No | Estándar |

### 3.5 `activities`

Actividades del campus y próximos cursos. El listado público muestra todas las activas; la home muestra hasta cuatro destacadas. Los cursos usan la misma tabla, con campos opcionales de curso.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Título |
| `description` | text | Sí | Descripción pública |
| `media_id` | bigint FK `media.id` | Sí | Imagen |
| `type` | varchar(20) | No | `actividad` o `curso` |
| `is_active` | boolean | No | Default `true`; baja lógica |
| `is_featured_home` | boolean | No | Default `false` |
| `home_order` | smallint | Sí | 1–4 si está destacada |
| `sort_order` | smallint | No | Listado general |
| `starts_at` | timestamp | Sí | Inicio (curso o actividad) |
| `schedule` | varchar(120) | Sí | Horario |
| `location` | varchar(180) | Sí | Lugar |
| `capacity` | smallint | Sí | Cupo |
| `price` | numeric(10,2) | Sí | Precio; no es pago online |
| `registration_open` | boolean | No | Default `false` |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Reglas:**
- Máximo 4 filas con `is_featured_home = true` y `is_active = true`; se valida en aplicación.
- `home_order` debe ser único entre las destacadas (1–4); se valida en aplicación.
- Los campos de curso pueden quedar nulos si `type = actividad`; se validan cuando `type = curso`.
- La planilla de inscripción de cursos no se modela en v1; queda para v1.1.

### 3.6 `events`

Eventos del campus. La home muestra un carrusel; la página de eventos lista los activos.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Título |
| `description` | text | Sí | Descripción |
| `media_id` | bigint FK `media.id` | Sí | Imagen |
| `starts_at` | timestamp | No | Fecha y hora |
| `location` | varchar(180) | Sí | Lugar |
| `is_active` | boolean | No | Default `true`; baja lógica |
| `is_historical` | boolean | No | Default `false`; eventos pasados |
| `sort_order` | smallint | No | Orden manual |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Decisión propuesta:** `is_historical` permite conservar eventos pasados visibles o archivados. Confirmar si los pasados se ocultan automáticamente por fecha.

### 3.7 `advertisements`

Publicidades laterales compartidas entre Campus y CIS. No es un CRM de sponsors: solo banner, enlace, vigencia y orden.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Nombre interno/alt |
| `media_id` | bigint FK `media.id` | No | Banner |
| `link_url` | varchar(500) | Sí | Destino |
| `starts_at` | timestamp | Sí | Inicio de vigencia |
| `ends_at` | timestamp | Sí | Fin de vigencia |
| `is_active` | boolean | No | Default `true` |
| `sort_order` | smallint | No | Orden |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** se muestran solo activas y dentro de vigencia. La venta, cobro y relación con sponsors queda fuera del sistema.

### 3.8 `posts` (Actualidad CIS)

Publicaciones de Actualidad con fotos/videos externos. No se almacenan fotos ni videos propios.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Título |
| `body` | text | Sí | Texto breve |
| `provider` | varchar(20) | No | `instagram`, `facebook`, `youtube` |
| `external_url` | varchar(500) | No | Enlace original |
| `embed_url` | varchar(500) | Sí | URL de embed si se usa |
| `published_at` | timestamp | No | Fecha de publicación |
| `is_active` | boolean | No | Default `true`; baja lógica |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** listado público paginado de 12, sin filtros, ordenado por `published_at` descendente. Sin subida local de media.

### 3.9 `teams`

Equipos del club (Sub 15, Sub 20, etc.). La misma entidad alimenta Equipos, Agenda y Estadísticas.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `name` | varchar(120) | No | Nombre del equipo |
| `media_id` | bigint FK `media.id` | Sí | Foto |
| `is_active` | boolean | No | Default `true` |
| `sort_order` | smallint | No | Orden |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** los equipos dados de baja no se ofrecen para nuevos partidos; sus datos históricos se conservan.

### 3.10 `players`

Jugadores por equipo, visibles en Estadísticas. Campos exactos de jugador pendientes de confirmar con el cliente.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `name` | varchar(160) | No | Nombre y apellido o nombre público |
| `number` | smallint | Sí | Dorsal, si aplica |
| `position` | varchar(60) | Sí | Posición, si se publica |
| `is_active` | boolean | No | Default `true` |
| `show_name` | boolean | No | Default `false`; autorización de publicación |
| `sort_order` | smallint | No | Orden |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla de privacidad:** por defecto no se publica el nombre completo de un jugador hasta contar con autorización; la decisión y autorización son responsabilidad del cliente. Un jugador pertenece a un equipo en esta versión; si se necesita multi-equipo, se migra a una tabla pivote.

### 3.11 `tournaments`

Campeonatos vigentes e históricos.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `name` | varchar(180) | No | Nombre |
| `year` | smallint | No | Año/season |
| `is_current` | boolean | No | Default `false` |
| `description` | text | Sí | Detalle |
| `sort_order` | smallint | No | Orden |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** los campeonatos históricos no se borran; dejan de ser `is_current` al finalizar.

### 3.12 `tournament_team`

Participación de un equipo en un campeonato y posición final. También permite saber qué campeonatos son vigentes para cada equipo.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `tournament_id` | bigint FK `tournaments.id` | No | Campeonato |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `position` | smallint | Sí | Posición final, si existe |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** único por (`tournament_id`, `team_id`). La posición puede quedar nula mientras el campeonato está en curso.

### 3.13 `matches`

Partidos: se propone una sola tabla para la Agenda (próximos) y las Estadísticas (resultados). La Agenda muestra `status = scheduled`; las estadísticas usan `status = played` y `result`.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `tournament_id` | bigint FK `tournaments.id` | Sí | Campeonato; nulo para amistosos |
| `opponent` | varchar(180) | No | Rival |
| `played_at` | timestamp | No | Fecha y hora |
| `location` | varchar(180) | Sí | Lugar |
| `is_home` | boolean | Sí | Local/visitante |
| `status` | varchar(20) | No | `scheduled`, `played`, `cancelled`; default `scheduled` |
| `result` | varchar(10) | Sí | `win` o `loss`; obligatorio si `played` |
| `score_for` | smallint | Sí | Sets/puntos a favor, si se registra |
| `score_against` | smallint | Sí | Sets/puntos en contra, si se registra |
| `notes` | text | Sí | Observaciones |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Decisión pendiente:** confirmar si la Agenda y las Estadísticas comparten esta tabla. La propuesta unifica para que un partido futuro pase a resultado sin duplicarlo. Si el cliente necesita separación total, se justifica con un caso de uso concreto.

### 3.14 `audit_logs`

Registro de acciones de administradores.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `user_id` | bigint FK `users.id` | Sí | Actor; nulo si sistema |
| `action` | varchar(80) | No | Crear, editar, publicar, subir, etc. |
| `auditable_type` | varchar(120) | No | Modelo afectado |
| `auditable_id` | bigint | No | ID afectado |
| `changes` | jsonb | Sí | Cambios relevantes, sin secretos |
| `ip` | varchar(45) | Sí | IP del actor |
| `user_agent` | varchar(500) | Sí | Navegador |
| `created_at` | timestamp | No | Fecha |

**Regla:** no guardar contraseñas, tokens ni datos innecesarios de menores.

## 4. Relaciones principales

- `users` 1:N `media` por `uploaded_by` y 1:N entidades por `created_by`/`updated_by`.
- `media` 1:N `activities`, `events`, `advertisements`, `teams`; y N:1 en los campos de `site_settings` (una fila).
- `teams` 1:N `players`, `matches`, `tournament_team`.
- `tournaments` 1:N `matches`, `tournament_team`.
- `users` 1:N `audit_logs`.
- `site_settings` es una fila única; `social_links` es independiente.
- `posts` no tiene relación con `media`; los embeds son externos.

## 5. Índices, unicidades y reglas de integridad

- `users.email` único.
- `media.path` único.
- `tournament_team` único (`tournament_id`, `team_id`).
- `activities`: índice (`is_active`, `is_featured_home`, `home_order`), (`type`, `is_active`), (`sort_order`).
- `events`: índice (`is_active`, `starts_at`).
- `advertisements`: índice (`is_active`, `starts_at`, `ends_at`).
- `posts`: índice (`is_active`, `published_at`).
- `teams`: índice (`is_active`, `sort_order`).
- `players`: índice (`team_id`, `is_active`, `sort_order`).
- `tournaments`: índice (`is_current`, `year`).
- `matches`: índice (`team_id`, `status`, `played_at`), (`tournament_id`, `status`), (`status`, `played_at`).
- `audit_logs`: índice (`user_id`, `created_at`), (`auditable_type`, `auditable_id`).
- FKs con integridad referencial; evitar cascadas que borren historia. Los borrados de panel son lógicos.
- `matches.result` y `score_*` pensados para resultados; no se duplican totales de ganados/perdidos: se calculan desde los partidos.
- No hay FK a un jugador desde un partido en v1; las estadísticas son por equipo/torneo.

## 6. Orden de migraciones propuesto

1. `users` (modificar la tabla base con `role`, `is_active`, `last_login_at`).
2. `media`.
3. `site_settings`.
4. `social_links`.
5. `activities`.
6. `events`.
7. `advertisements`.
8. `posts`.
9. `teams`.
10. `tournaments`.
11. `tournament_team`.
12. `matches`.
13. `players`.
14. `audit_logs`.

Las tablas estándar de Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`) no se duplican en este MER.

## 7. Trazabilidad con HUs

| HU | Tablas principales |
|---|---|
| C-01 Home y menú | `activities`, `events`, `advertisements`, `site_settings` |
| C-01/C-02/C-03 Actividades y cursos | `activities`, `media` |
| C-01/C-04 Eventos | `events`, `media` |
| C-05 Contacto/CV/redes | `site_settings`, `social_links`, `media` |
| C-06 Publicidad | `advertisements`, `media` |
| V-01/V-02 Agenda CIS | `teams`, `matches` |
| V-03 Actualidad | `posts` |
| V-04 Equipos | `teams`, `media` |
| V-06/V-07 Estadísticas | `teams`, `players`, `tournaments`, `tournament_team`, `matches` |
| V-08 Imágenes editables | `site_settings`, `media` |
| A-01/A-02 Login y auditoría | `users`, `audit_logs` |

## 8. Decisiones abiertas

1. **Agenda y Estadísticas:** confirmar si comparten `matches` (propuesta) o si se separan.
2. **Jugadores:** confirmar campos (nombre, número, posición, foto) y si se publican nombres de menores. `show_name` queda en `false` por defecto.
3. **Eventos históricos:** confirmar si se ocultan por fecha o se marcan con `is_historical`.
4. **Cursos/planilla:** v1 solo actividades con campos de curso; la planilla se modela en v1.1.
5. **Contacto:** confirmar si los datos de contacto se editan desde el panel y qué campos exactos se publican.
6. **Redes:** confirmar plataformas y si el mismo logo de Contacto es el del Campus.
7. **Imágenes:** definir tamaños máximos y formatos aceptados para hero, logos, equipos y publicidades.
8. **2FA:** si se exige, agregar campos/configuración específicos; no está modelado en esta versión.
9. **Partidos completos / YouTube:** confirmar si se mantiene una página adicional; no requiere tabla nueva.
10. **Login:** confirmar `/logincampus`; el path no es un control de seguridad.

## 9. Seguridad y privacidad

- Autenticación por sesión para administradores; no hay registro de visitantes ni recuperación pública de cuentas.
- Validación de autorización en cada acción del panel; dos cuentas `admin` con auditoría.
- Imágenes: validación de MIME real, tamaño y dimensiones; re-encode; almacenamiento fuera del webroot; nombres saneados.
- CV: solo PDF, tamaño limitado y MIME validado.
- Actualidad: solo enlaces/embeds externos; no se guardan archivos de redes.
- Datos de menores: `players.show_name` por defecto `false`; autorizaciones y política de privacidad a cargo del cliente.
- Consultas mediante Eloquent/Query Builder con bindings; sin concatenación de input en SQL.
- No se guardan contraseñas, tokens ni datos sensibles en logs de auditoría.
- Backups y restauración se definen antes del lanzamiento; el modelo no incluye tablas de backups.

## 10. Fuera del MER v1

- Cuentas o perfiles de visitantes.
- Inscripción online al club o pagos.
- Planilla de cursos y formulario público (v1.1).
- Gestión comercial de sponsors (venta, cobro, facturación).
- WebSockets, chat, notificaciones en tiempo real.
- Medios locales de Actualidad.
- Multi-club/multi-campus.
- App móvil.
