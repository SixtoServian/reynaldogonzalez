# MER y diccionario de datos — Campus de Vóley Reynaldo González / Club Independencia Star

**Versión:** 0.2 — decisiones de normalización y medios aplicadas  
**Fecha:** 2026-12-23  
**Estado:** Revisión técnica; pendiente confirmar nombres de menores, 2FA y ajustes finales de campos  
**Base:** SOW v0.4 (Opción B), backlog v0.3, prototipo v2.1  
**Motor:** PostgreSQL 18 (producción) / SQLite para tests

---

## 1. Convenciones y decisiones aplicadas

- Tablas y columnas en inglés; interfaz y contenido en español.
- Todas las tablas de negocio llevan `id` (bigint), `created_at` y `updated_at` salvo indicación.
- **No se borran datos desde el panel**: se usa baja lógica (`is_active = false` o estado equivalente). Los históricos se conservan.
- **Imágenes locales:** solo hero/central, logos, foto del dueño, CV PDF y banners de publicidad. Las fotos/videos de Actualidad, actividades, eventos y equipos se publican mediante enlaces de redes sociales. Si el cliente pide almacenar más medios localmente, se renegocia almacenamiento y costo.
- **2FA:** no se exige en v1. Se puede agregar como mejora; las cuentas `admin` usan contraseña robusta, rate limiting y bloqueo temporal.
- **Actualidad:** nunca usa `media_id`; sus fotos/videos son externos.
- **Baja lógica:** no se eliminan equipos, jugadores, campeonatos, partidos ni eventos desde el panel; se conservan para estadísticas e historial.
- **Normalización aplicada:** 1NF, 2NF, 3NF, BCNF y 4NF. Las relaciones N:M se resuelven con tablas puente y los atributos que dependen de la relación viven en la tabla puente. No hay grupos repetidos ni dependencias multivaluadas. No se almacenan valores derivados (por ejemplo, totales de ganados/perdidos).
- **Agenda y Estadísticas:** comparten `matches` porque son el mismo hecho. La agenda muestra partidos `scheduled`; las estadísticas usan `played` y `result`. No se separan porque duplicarían equipo, fecha y rival.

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

    MEDIA ||--o{ HERO_SETTINGS : usado_en
    MEDIA ||--o{ CONTACT_SETTINGS : usado_en
    MEDIA ||--o{ ADVERTISEMENTS : banner

    TEAMS ||--o{ TEAM_PLAYER : tiene
    PLAYERS ||--o{ TEAM_PLAYER : integra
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
    HERO_SETTINGS {
      bigint id PK
      bigint campus_hero_logo_media_id FK
      bigint campus_hero_background_media_id FK
      bigint cis_hero_logo_media_id FK
      bigint cis_hero_shield_media_id FK
      bigint cis_hero_background_media_id FK
    }
    CONTACT_SETTINGS {
      bigint id PK
      string owner_name
      bigint owner_photo_media_id FK
      bigint logo_media_id FK
      bigint cv_media_id FK
      string email
    }
    ACTIVITIES {
      bigint id PK
      string title
      string image_url
      string type
      boolean is_active
      boolean is_featured_home
      tinyint home_order
    }
    EVENTS {
      bigint id PK
      string title
      string image_url
      timestamp starts_at
      boolean is_active
    }
    ADVERTISEMENTS {
      bigint id PK
      string title
      bigint media_id FK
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
      string photo_url
      boolean is_active
    }
    PLAYERS {
      bigint id PK
      string name
      boolean show_name
    }
    TEAM_PLAYER {
      bigint id PK
      bigint team_id FK
      bigint player_id FK
      smallint number
      string position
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

**Regla:** el cliente recibe dos cuentas `admin`. El path de login no es un control de seguridad. La seguridad real es contraseña fuerte, rate limiting, bloqueo y, si se aprueba, 2FA.

### 3.2 `media`

Archivos locales permitidos: hero/central, logos, foto del dueño, CV y banners de publicidad. No se usa para fotos/videos de Actualidad, actividades, eventos ni equipos.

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

**Regla:** validación de tipo, tamaño y dimensiones; re-encode de imágenes; PDF solo para CV; nunca HTML/SVG ejecutable. El archivo se guarda fuera del webroot.

### 3.3 `hero_settings` y `contact_settings`

Dos filas únicas (`id = 1`), separadas porque son conceptos independientes. El panel las actualiza y audita.

#### 3.3.1 `hero_settings`

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Fila única |
| `campus_hero_logo_media_id` | bigint FK `media.id` | Sí | Logo del hero Campus |
| `campus_hero_background_media_id` | bigint FK `media.id` | Sí | Fondo del hero Campus |
| `cis_hero_logo_media_id` | bigint FK `media.id` | Sí | Logo CIS |
| `cis_hero_shield_media_id` | bigint FK `media.id` | Sí | Escudo CIS |
| `cis_hero_background_media_id` | bigint FK `media.id` | Sí | Fondo hero CIS |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

#### 3.3.2 `contact_settings`

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Fila única |
| `owner_name` | varchar(120) | Sí | Nombre visible del dueño |
| `owner_photo_media_id` | bigint FK `media.id` | Sí | Foto del dueño |
| `logo_media_id` | bigint FK `media.id` | Sí | Logo en Contacto |
| `cv_media_id` | bigint FK `media.id` | Sí | CV PDF |
| `email` | varchar(190) | Sí | Editable |
| `phone` | varchar(50) | Sí | Editable |
| `whatsapp` | varchar(50) | Sí | Editable |
| `address` | varchar(255) | Sí | Editable |
| `hours` | varchar(255) | Sí | Editable |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** los datos de contacto son editables desde el panel. Los archivos referenciados no se borran si están en uso.

### 3.4 `social_links`

Redes sociales; el admin las ordena y activa.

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

Actividades y próximos cursos. La home muestra hasta cuatro destacadas.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Título |
| `description` | text | Sí | Descripción pública |
| `image_url` | varchar(500) | Sí | Imagen enlazada desde redes; no local |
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

**Reglas:** máximo 4 filas activas destacadas; `home_order` único 1–4; campos de curso opcionales si `type = actividad`. No se incluye planilla de inscripción en v1.

### 3.6 `events`

Eventos del campus. Se conservan los eventos pasados; no se borran.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Título |
| `description` | text | Sí | Descripción |
| `image_url` | varchar(500) | Sí | Imagen enlazada desde redes; no local |
| `starts_at` | timestamp | No | Fecha y hora |
| `location` | varchar(180) | Sí | Lugar |
| `is_active` | boolean | No | Default `true`; permite ocultar sin borrar |
| `sort_order` | smallint | No | Orden |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Decisión:** no se agrega `is_historical`; es derivable de `starts_at`. Los eventos pasados se conservan en la tabla y se pueden ocultar con `is_active`. Sin fotos/videos locales.

### 3.7 `advertisements`

Publicidades laterales compartidas entre Campus y CIS. No es un CRM de sponsors.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `title` | varchar(180) | No | Nombre interno/alt |
| `media_id` | bigint FK `media.id` | No | Banner local |
| `link_url` | varchar(500) | Sí | Destino |
| `starts_at` | timestamp | Sí | Inicio de vigencia |
| `ends_at` | timestamp | Sí | Fin de vigencia |
| `is_active` | boolean | No | Default `true` |
| `sort_order` | smallint | No | Orden |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** banners locales; se muestran solo activos y dentro de vigencia. La venta, cobro y relación con sponsors queda fuera del sistema.

### 3.8 `posts` (Actualidad CIS)

Publicaciones con fotos/videos externos. No hay `media_id`.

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

**Regla:** listado público paginado de 12, sin filtros, ordenado por `published_at` descendente. Sin almacenamiento local de media.

### 3.9 `teams`

Equipos del club. La misma entidad alimenta Equipos, Agenda y Estadísticas.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `name` | varchar(120) | No | Nombre del equipo |
| `photo_url` | varchar(500) | Sí | Foto enlazada desde redes; no local |
| `is_active` | boolean | No | Default `true` |
| `sort_order` | smallint | No | Orden |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** la baja es lógica; los históricos se conservan.

### 3.10 `players` y `team_player`

Un jugador es una persona; su pertenencia a un equipo es una relación N:M. Dorsal y posición dependen de la membresía, no del jugador. El nombre no se duplica.

#### `players`

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `name` | varchar(160) | No | Nombre |
| `show_name` | boolean | No | Default `false`; autorización de publicación |
| `created_at` / `updated_at` | timestamp | No | Estándar |

#### `team_player`

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `player_id` | bigint FK `players.id` | No | Jugador |
| `number` | smallint | Sí | Dorsal en ese equipo |
| `position` | varchar(60) | Sí | Posición en ese equipo |
| `is_active` | boolean | No | Default `true`; membresía vigente |
| `sort_order` | smallint | No | Orden |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Reglas:** único (`team_id`, `player_id`); un jugador puede estar en más de un equipo sin duplicar su nombre. `show_name` define si el nombre se publica; por defecto no. La autorización de nombres de menores queda a cargo del cliente.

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

**Regla:** los históricos no se borran; dejan de ser `is_current` al finalizar.

### 3.12 `tournament_team`

Participación de un equipo en un campeonato y posición final.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `tournament_id` | bigint FK `tournaments.id` | No | Campeonato |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `position` | smallint | Sí | Posición final, si existe |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** único (`tournament_id`, `team_id`); la posición puede quedar nula mientras el campeonato está en curso.

### 3.13 `matches`

Partidos de Agenda y Estadísticas en una sola tabla. No se almacenan totales ni resultado derivado de otro campo.

| Campo | Tipo | Nulo | Regla |
|---|---|---:|---|
| `id` | bigint PK | No | Identificador |
| `team_id` | bigint FK `teams.id` | No | Equipo |
| `tournament_id` | bigint FK `tournaments.id` | Sí | Campeonato; nulo para amistosos |
| `opponent` | varchar(180) | No | Rival |
| `played_at` | timestamp | No | Fecha y hora |
| `location` | varchar(180) | Sí | Lugar |
| `status` | varchar(20) | No | `scheduled`, `played`, `cancelled`; default `scheduled` |
| `result` | varchar(10) | Sí | `win` o `loss`; obligatorio si `played` |
| `notes` | text | Sí | Observaciones |
| `created_by` | bigint FK `users.id` | Sí | Autor |
| `updated_by` | bigint FK `users.id` | Sí | Último editor |
| `created_at` / `updated_at` | timestamp | No | Estándar |

**Regla:** la Agenda muestra `status = scheduled`; las Estadísticas usan `status = played` y `result`. No se guardan `score_for`/`score_against` porque el resultado es el dato necesario y no se duplica. Si el cliente pide sets/puntos, se agrega como cambio. No se separa Agenda y Estadísticas: es la misma entidad y separarla duplicaría datos.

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

## 4. Media: qué se guarda y qué se enlaza

| Tipo | Almacenamiento | Calidad / límite propuesto |
|---|---|---|
| Hero/central Campus y CIS (fondos, logos, escudo) | Local | Alta calidad; fondo recomendado 2400×1600, máximo 5 MB; logos/escudo recomendado 800×800, máximo 2 MB |
| Foto del dueño y logo de Contacto | Local | Máximo 2 MB; imagen optimizada |
| CV | Local | Solo PDF; máximo 10 MB |
| Banners de publicidad | Local | Máximo 2 MB; formato según diseño |
| Imagen de actividades | Enlace externo (redes) | URL validada; sin archivo local |
| Imagen de eventos | Enlace externo (redes) | URL validada; sin archivo local |
| Foto de equipos | Enlace externo (redes) | URL validada; sin archivo local |
| Fotos/videos de Actualidad | Enlace/embed externo | Sin archivo local |
| Fotos de jugadores | No se incluyen en v1 | — |

**Regla de almacenamiento:** con esta política el servidor de 20 GB queda holgado. Si el cliente exige guardar localmente fotos/videos de actividades, eventos, equipos o Actualidad, se renegocia almacenamiento, backups y posible ampliación del servidor. **No se sube a la base de datos; los archivos van a disco y la base guarda solo metadatos.**

## 5. Índices, unicidades y reglas de integridad

- `users.email` único.
- `media.path` único.
- `tournament_team` único (`tournament_id`, `team_id`).
- `team_player` único (`team_id`, `player_id`).
- `activities`: índice (`is_active`, `is_featured_home`, `home_order`), (`type`, `is_active`), (`sort_order`).
- `events`: índice (`is_active`, `starts_at`).
- `advertisements`: índice (`is_active`, `starts_at`, `ends_at`).
- `posts`: índice (`is_active`, `published_at`).
- `teams`: índice (`is_active`, `sort_order`).
- `team_player`: índice (`team_id`, `is_active`, `sort_order`), (`player_id`).
- `tournaments`: índice (`is_current`, `year`).
- `matches`: índice (`team_id`, `status`, `played_at`), (`tournament_id`, `status`), (`status`, `played_at`).
- `audit_logs`: índice (`user_id`, `created_at`), (`auditable_type`, `auditable_id`).
- FKs con integridad referencial; evitar cascadas que borren historia. Los borrados de panel son lógicos.
- No se guardan totales de ganados/perdidos; se calculan desde `matches` con `status = played`.

## 6. Orden de migraciones propuesto

1. `users` (modificar la tabla base con `role`, `is_active`, `last_login_at`).
2. `media`.
3. `hero_settings`.
4. `contact_settings`.
5. `social_links`.
6. `activities`.
7. `events`.
8. `advertisements`.
9. `posts`.
10. `teams`.
11. `players`.
12. `team_player`.
13. `tournaments`.
14. `tournament_team`.
15. `matches`.
16. `audit_logs`.

Las tablas estándar de Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`) no se duplican en este MER.

## 7. Trazabilidad con HUs

| HU | Tablas principales |
|---|---|
| C-01 Home y menú | `activities`, `events`, `advertisements`, `hero_settings` |
| C-01/C-02/C-03 Actividades y cursos | `activities` |
| C-01/C-04 Eventos | `events` |
| C-05 Contacto/CV/redes | `contact_settings`, `social_links`, `media` |
| C-06 Publicidad | `advertisements`, `media` |
| V-01/V-02 Agenda CIS | `teams`, `matches` |
| V-03 Actualidad | `posts` |
| V-04 Equipos | `teams` |
| V-06/V-07 Estadísticas | `teams`, `players`, `team_player`, `tournaments`, `tournament_team`, `matches` |
| V-08 Imágenes editables | `hero_settings`, `contact_settings`, `media` |
| A-01/A-02 Login y auditoría | `users`, `audit_logs` |

## 8. Decisiones abiertas

1. **Nombres de menores:** confirmar autorización y si se publican nombres completos. `show_name` queda en `false` por defecto.
2. **2FA:** no exigido en v1. Si se requiere, se agrega como mejora.
3. **Banners de publicidad:** se asumen locales; confirmar si son archivos que entrega el club.
4. **Campos de jugador:** se proponen nombre, número y posición; confirmar si se agrega foto o más datos.
5. **Eventos pasados:** se conservan; no se agrega `is_historical`. Confirmar si la página pública los muestra u oculta por fecha.
6. **Contacto:** confirmar qué campos exactos se publican y si el logo de Contacto es el mismo del Campus.
7. **Tamaños de imagen:** los límites de la sección 4 son propuestos; confirmar.
8. **Login:** confirmar `/logincampus`; el path no es un control de seguridad.
9. **Partidos completos / YouTube:** confirmar si se mantiene una página adicional; no requiere tabla nueva.

## 9. Seguridad y privacidad

- Autenticación por sesión para administradores; no hay registro de visitantes ni recuperación pública de cuentas.
- Validación de autorización en cada acción del panel; dos cuentas `admin` con auditoría.
- Imágenes locales: validación de MIME real, tamaño y dimensiones; re-encode; almacenamiento fuera del webroot; nombres saneados.
- CV: solo PDF, tamaño limitado y MIME validado.
- Actualidad, actividades, eventos y equipos: solo enlaces/embeds externos; no se guardan archivos.
- Datos de menores: `show_name` por defecto `false`; autorizaciones y política de privacidad a cargo del cliente.
- Consultas mediante Eloquent/Query Builder con bindings; sin concatenación de input en SQL.
- No se guardan contraseñas, tokens ni datos sensibles en logs de auditoría.
- Backups y restauración se definen antes del lanzamiento; el modelo no incluye tablas de backups.
- **2FA** no incluido en v1; se recomienda incorporarlo en una siguiente iteración.

## 10. Fuera del MER v1

- Cuentas o perfiles de visitantes.
- Inscripción online al club o pagos.
- Planilla de cursos y formulario público (v1.1).
- Gestión comercial de sponsors (venta, cobro, facturación).
- WebSockets, chat, notificaciones en tiempo real.
- Medios locales de Actualidad, actividades, eventos o equipos.
- Multi-club/multi-campus.
- App móvil.
- Fotos de jugadores.
