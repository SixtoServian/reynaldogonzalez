# Prototipos — Home del club

**Qué son:** maquetas navegables de la home, para acordar el diseño **antes** de escribir código de producto (Fase 3 del playbook: wireframes / prototipo).

**Qué NO son:** la aplicación. No tienen base de datos, ni login, ni panel, ni backend. No se conectan con Laravel. Los textos, sponsors, avisos y publicaciones son inventados.

## Versiones

| Versión | Estado | Notas |
|---|---|---|
| v0.1 | Rechazada por el cliente | Layout de 3 columnas sobre fondo claro. "No le gustó". |
| v0.2 | Para mostrar | Rediseño inspirado en `clubvoleyifach.es`: cabecera blanca, hero con tipografía serif y tarjeta que se monta, acento rojo del escudo. |
| v0.3 | Para mostrar | Agrega la vista **Equipos**, con la referencia `clubvoleyifach.es/equipos/`: cabecera de página con título y grilla de fotos por categoría. |
| v0.4 | Para mostrar | Franjas laterales más angostas (132 / 220 px), fotos de equipo en 4:5 y **foto real** `imagenes/equipo.jpeg` en la grilla y en el feed. |
| v0.5 | Para mostrar | **Home editorial** según `clubvoleyifach.es`: sin franjas laterales. Hero con foto, Agenda, Últimas en 3 columnas, preview de Equipos, banda de sponsors, CTA "Unite al club" y bloque de contacto con WhatsApp, mail, dirección y redes. |
| v1.0 | Candidato / arranque | Paquete completo: sitio público + vista **Inscribirme** (formulario) + **panel de operadores** (`admin.html`) con auditoría. |
| v1.1 | Candidato | Publicidad de vuelta **al costado** (franja izquierda del feed), sección **Instituto** (capacitación docente) y **tablas de planteles por posición**. |
| v1.2 | Candidato | Publicidad al costado **como en la v0.1**: franja de 186 px con banners grandes. Sin rotación automática: se cambia con los puntos. |
| v1.3 | Candidato | Se quita `aspect-ratio` (alturas fijas), foto del hero como `<img>`, `color-scheme: light`. |
| v1.4 | Aprobado por el dev | Renombrado todo `ad-*` (Brave Shields lo ocultaba), foto del hero embebida (data URI). |
| v2.0 | Para el cliente | **Cambio de concepto:** el sitio es el **Campus de Vóley Reynaldo González**; el **Club Independencia Star** es su sección de vóley (`club.html`). Publicidad con varios bloques apilados al costado. |
| **v2.1** | **Vigente para el cliente** | Quita botones del hero, achica la franja, agrega páginas de **Actividades** y **Eventos** (galería), foto del dueño en contacto y **quita el formulario** del CIS (inscripción presencial). |

## Dónde está publicado

**https://cis-for.sytes.net/** — raíz del dominio, servida por nginx 1.26.3 en la VM `CISFORVM`
(Debian 13, PHP 8.5, MariaDB). HTTPS lo termina un OpenResty delante de la VM. Nota (2026-12-22): el prototipo es estático; la base de datos de producción definida para el proyecto es PostgreSQL 16+.

- Document root: `/var/www/prototipo/` (`index.html` + `assets/escudo.jpg`)
- Virtual host: `/etc/nginx/sites-available/prototipo` (`default_server`, `Cache-Control: no-store`)
- `noindex, nofollow`. La ruta vieja `/prototipo.html` redirige 301 a `/`.

El 2026-12-13 se eliminó de la VM todo lo que no era de este proyecto (ADOPTAPP, su vhost y su
base). Backups en `/root/backups/` de la VM.

## v0.5 — qué incluye

**Vistas** (se cambian desde el menú):

1. **Inicio** — home editorial sin franjas laterales.
2. **Equipos** — grilla de fotos por categoría.
3. **Partidos** — links a partidos completos en YouTube.
4. **Estadísticas** — vista previa (módulo v1.1).

**Home (v0.5), orden:**

1. **Hero** con foto real del equipo (tarjeta que se monta) y CTA *Unite al club*.
2. **Agenda** — próximo partido + 2 eventos con *Inscribirme*.
3. **Últimas del club** — feed de 3 columnas con scroll infinito y filtros.
4. **Equipos (preview)** — 3 categorías con link a la vista completa.
5. **Sponsors** — banda horizontal de 4 comercios (reemplaza la franja izquierda).
6. **CTA** *¿Te sumás al club?*
7. **Contacto** — WhatsApp, correo, dirección, redes + escudo (según la página de contacto de la referencia).

**Otras funciones:** cabecera fija blanca con menú, lightbox de publicaciones y de equipos, menú móvil, `prefers-reduced-motion`.

> Los datos de contacto son **de ejemplo** (+54 9 3704 123 456, contacto@cisformosa.org). Reemplazar por los del club.

## v1.2 — cambios

- La franja de publicidad vuelve al **tamaño de la v0.1**: 186 px de ancho, banner 1:1.06, tipografía grande.
- **Sin movimiento automático**: los banners se cambian con los puntos; ya no rota cada 5 segundos.
- Sigue siendo *sticky* y en móvil se convierte en carrusel horizontal.
- **Responsive ajustado:** el feed pasa a **2 columnas** por debajo de 1200 px (ventanas medianas y notebooks con zoom) y a 1 columna + menú hamburguesa por debajo de 900 px. Corregido un desborde horizontal de 1 px en móvil.
- **Escudo embebido** en el HTML (data URI): el logo se ve aunque falte la carpeta `assets/`.
- **Fallbacks** para navegadores sin `aspect-ratio` y fondo de respaldo en la foto del hero.
- **`diagnostico.html`** en el sitio: muestra ancho, zoom, navegador y soporte CSS. Se usa para depurar por qué un equipo ve distinto la página.

## v1.1 — cambios

- **Publicidad al costado**: franja izquierda sticky con carrusel de sponsors, junto al feed (se sacó la banda inferior). En móvil pasa a carrusel horizontal.
- **Instituto de vóley**: sección con escuelita/formativas/primera y **capacitación para docentes** (charlas del director).
- **Tablas de posiciones**: en Estadísticas, planteles por categoría (jugadora, posición, camiseta).
- **Teléfonos de informes** en Contacto.
- Insumo del secretario documentado en `docs/02-insumo-secretario.md`.

## v1.0 — paquete de arranque

- **`index.html`** — sitio público (base v0.5) + vista **Inscribirme**: formulario
  de inscripción a eventos (evento, nombre, DNI, teléfono, email, edad, tutor si es
  menor, comentario y consentimiento), con estado de éxito y panel lateral de datos
  del evento.
- **`admin.html`** — **panel de operadores**: resumen con contadores y auditoría
  ("quién hizo qué"), tablas de Publicaciones, Avisos, Publicidades, Equipos e
  Inscriptos, y alta de contenido en un formulario lateral (título, tipo, fecha,
  resumen, media, estado). Se guarda como "Operador 2".
- `admin.html?nuevo=publicaciones` abre el alta directamente, para demos.
- En la vista Inscribirme hay un link "Ver cómo lo carga el operador" que lleva al panel.

## Cómo abrirlo

Doble clic en `v0.2/index.html`, o:

```sh
xdg-open docs/prototipo/v0.2/index.html
```

Son dos archivos (`index.html` + `assets/escudo.jpg`): no necesita internet, ni `npm`, ni servidor.

## Qué es simulado y hay que decidir con el cliente

1. **Nombre y localidad** — CIS Formosa. El escudo real está en la cabecera.
2. **Escudo** — el JPEG trae fondo con rayas: conviene un PNG con transparencia o un isotipo para tamaños chicos.
3. **Colores** — azul noche + rojo del escudo + ámbar. ¿El cliente los quiere así?
4. **Formato de las publicaciones**: hoy título + resumen + media. ¿Nota larga o foto + epígrafe?
5. **Fotos reales**: los placeholders son degradados. Con fotos del club el hero cambia por completo.
6. **Estadísticas** — `v1.1`, con carga por partido (nunca punto por punto).

## Capturas (v0.3)

- `captura-inicio.png` — Inicio, 1440×1000
- `captura-equipos.png` — vista Equipos, con la foto real
- `captura-equipos.png` — vista Equipos
- `captura-partidos.png` — vista Partidos
- `captura-estadisticas.png` — vista Estadísticas
- `captura-mobile.png` — Inicio, 390×844

Referencias visuales: `referencia-ifach.png` (home) y `referencia-ifach-equipos.png` (equipos).

## Registro

| Versión | Fecha | Cambio |
|---|---|---|
| v0.1 | 2026-12-13 | Primera maqueta, layout de 3 columnas |
| v0.1.1 | 2026-12-13 | Escudo real, favicon, `theme-color` |
| v0.2 | 2026-12-14 | Rediseño tipo editorial según referencia; vistas Partidos y Estadísticas; hero con tarjeta |
| v0.3 | 2026-12-14 | Vista Equipos según `clubvoleyifach.es/equipos/` |
| v0.4 | 2026-12-14 | Franjas más angostas (132/220 px); grilla de equipos 4:5; foto real del club |
| v0.5 | 2026-12-14 | Home editorial sin franjas; agenda, sponsors, CTA y contacto |

## Notas para el desarrollo (aprendidas del prototipo)

- **Nunca nombrar clases o ids con prefijo `ad-` / `ad` / `sponsors`.** Brave (y EasyList) los pueden ocultar como si fueran anuncios. Usar `lateral-*`, `publicidades`, etc. Esto aplica al front real.
- **No usar `aspect-ratio` como única fuente de altura de imágenes.** Definir altura fija o usar `<img>` con dimensiones explícitas. En Brave/Chrome viejos o con filtros, se ve como una franja.
- **Imágenes críticas con dimensiones declaradas** (`width`/`height`) y, para prototipos, embebidas en data URI.
- **Navegadores soportados:** últimas 2 versiones de Chrome, Edge, Firefox y Safari. No IE. Brave se comporta como Chrome salvo Shields.
- **Brave:** si Shields bloquea scripts, el feed y las vistas no funcionan (son JS). Verificar con "Bloquear scripts" apagado.
- **Cache:** el HTML se sirve con `Cache-Control: no-store`; los cambios se ven con Ctrl+Shift+R. El pill de versión abajo a la derecha permite verificar qué versión está cargada.

## v2.0 — cambio de concepto

El sitio dejó de ser "la web del club" y pasó a ser **la web del Campus de Vóley Reynaldo González**.
El **Club Independencia Star (CIS)** es el club de vóley dentro del campus y tiene su propia sección.

### Archivos

- **`index.html`** — Home del **Campus**: logo y nombre del campus, hero, actividades,
  **carrusel de eventos** en el medio, bloque del Club Independencia Star, contacto.
- **`club.html`** — Sección del **Club Independencia Star**: hero del club, agenda,
  feed de publicaciones, equipos, partidos (YouTube), estadísticas, planteles e inscripciones.
- **`admin.html`** — Panel de operadores (se mantiene).
- **`assets/campus.jpg`** — logo real del campus (300 px).
- **`assets/escudo.jpg`** — escudo del club.
- **`assets/equipo.jpg`** — foto del equipo Sub-16.

### Concepto

1. **Campus = marca principal** (teal del logo). Es el sitio.
2. **Club Independencia Star = sección de vóley** (rojo del escudo). Se entra desde la home.
3. **Publicidad**: tres bloques apilados en la franja izquierda, sin rotación automática.
   El rail no es *sticky*: los bloques van bajando con la página.
4. **Carrusel de eventos**: en el campus, con flechas y scroll nativo (manual).
5. El contenido de **instituto y capacitación docente** pasó de la web del club a **Actividades del campus**.
6. La web del club usa la cabecera con logo y nombre del campus, y un link "Campus" para volver.

> Pendiente de confirmación del cliente: actividades reales del campus, datos de contacto,
> colores definitivos y si el carrusel de eventos debe moverse automáticamente.


## v2.1 — feedback del cliente

- **Campus:** se quitaron los dos botones del hero y se achicó la franja (también en el hero del club).
- **Actividades y Eventos**: nuevas páginas con formato de galería (`actividades.html`, `eventos.html`).
  El menú superior y los enlaces de los bloques de la home llevan a ellas.
- **Contacto**: junto al logo del campus se agregó la foto de **Reynaldo González** (`assets/reynaldo.jpg`).
- **CIS**: se eliminó el formulario de inscripción. La vista `#inscribirme` ahora da información
  para inscribirse **presencialmente**: dónde, qué llevar, horarios y contacto. No hay forms públicos.
- La publicidad sigue con tres bloques al costado; el bloque de entrada al Club se mantuvo.
- El CSS del campus pasó a `campus.css` para compartirlo entre `index.html`, `actividades.html` y `eventos.html`.
