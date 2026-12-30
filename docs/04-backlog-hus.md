# Backlog de HUs — Campus de Vóley Reynaldo González / Club Independencia Star

**Versión:** 0.3 · **Fecha:** 2026-12-23  
**Estado:** Opción B seleccionada por el proveedor; base del SOW; a validar con el cliente.  
**Fuente:** feedback del cliente del 2026-12-20 y 2026-12-22 + prototipo v2.1 aprobado.  
**Formato:** `Como [rol], quiero [acción], para [beneficio]` + criterios de aceptación.

> **Leyenda de prioridad:** M = Must · S = Should · C = Could · W = Won't (v1).  
> **Versión:** v1 = primer lanzamiento · v1.1 = siguiente entrega.  
> Las HUs con ⚠️ dependen de una decisión abierta (ver sección 11).

---

## 1. Cambios respecto del alcance anterior

| Tema | Antes | Ahora |
|---|---|---|
| Administradores | 3 operadores por turno | **2 administradores** (dueño + una persona que designe) |
| Login | Botón visible / panel | Ruta **`/logincampus`**, sin enlace en el sitio ▸ revisar seguridad |
| Menú del campus | Incluía Club e Inscribite | **Inicio, Actividades, Eventos, Contacto** |
| Menú del CIS | Botón "Inscribite" | **Inscribirme** como ítem de menú → datos de contacto |
| Hero del campus | Configurable desde panel | **Editable**: logo y fondo desde el panel (corregido v0.2) |
| Hero del CIS | Dos botones | **Sin botones**; logo/escudo/fondo editables |
| Actualidad | Scroll infinito + filtros + media local | **Paginado de 12**, sin filtros, fotos/videos de IG/FB, videos de YouTube |
| Equipos | Categorías fijas | CRUD de equipos con foto + título |
| Agenda CIS | Partidos y eventos | **Próximos partidos**, editable |
| Estadísticas | Tabla de puntos | **Por equipo**: jugadores, campeonatos, ganados/perdidos con fechas, historial de posiciones |
| Cursos | No existía | Actividades tipo curso + **planilla de anotados** |
| Publicidad | 3 bloques apilados | Igual, pero **CRUD desde el panel** y compartida campus/CIS |

---

## 2. Roles y permisos (propuesta)

| Rol | Quién | Alcance |
|---|---|---|
| **Visitante** | Público | Ver todo el contenido público. Sin registro ni login. |
| **Administrador** (×2) | Dueño + persona designada | CRUD de actividades, eventos, publicaciones, equipos, estadísticas, cursos, publicidades, contacto, CV, redes, imágenes del campus y del CIS. Ve auditoría. No gestiona usuarios ni servidor. |
| **Técnico** (×1) | Desarrollador / mantenimiento | Acceso técnico: backups, configuración, usuarios, deploy. **No** carga contenido. El cliente no usa este rol. |

**Regla:** los visitantes no se registran. La inscripción al club es **presencial**. La única excepción posible es la preinscripción a cursos (⚠️ ver 11.4).

---

## 3. Épica 1 — Sitio público del campus

### HU-C01 · Home del campus y menú
**Como** visitante, **quiero** ver la home del campus con las secciones aprobadas y un menú coherente, **para** entender la oferta del campus y llegar a cada sección.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La home muestra en orden: hero del campus, Actividades (hasta 4 burbujas activas), Eventos (carrusel), acceso al Club Independencia Star, Contacto y publicidad lateral.
- [ ] El hero **no tiene botones**. Su logo y su foto de fondo **son editables desde el panel** (ver HU-V08); los cambios quedan auditados.
- [ ] El menú superior contiene: **Inicio, Actividades, Eventos y Contacto**. No contiene "Inscribite" ni "Club Independencia Star".
- [ ] El Club Independencia Star se sigue accediendo desde su bloque de la home.
- [ ] El menú en móvil se colapsa en hamburguesa y funciona con teclado.
- [ ] Sin scroll horizontal entre 360 px y 1920 px.

**Notas:** confirmar si "Contacto" debe ser un ancla de la home o una página propia. "Actividades" y "Eventos" hoy abren sus páginas anexas (actividades.html y eventos.html).

---

### HU-C02 · Actividades del campus (público)
**Como** visitante, **quiero** ver las actividades del campus y los próximos cursos, **para** saber qué se dicta y cómo anotarme.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La home muestra **hasta 4 burbujas activas** de actividades. El administrador decide cuáles cuatro están activas. Si hay menos de cuatro, se muestran las disponibles sin huecos vacíos.
- [ ] Cada burbuja muestra título, imagen, descripción breve y una acción ("Ver más", "Anotarme" o "Consultar").
- [ ] Una actividad de tipo **curso** se distingue visualmente y puede mostrar la acción "Anotarme" si tiene inscripción abierta.
- [ ] La página `actividades.html` lista todas las actividades activas con formato de galería (foto + título).
- [ ] Las actividades dadas de baja no aparecen en la home ni en la página.
- [ ] El menú "Actividades" lleva a la página de actividades.

**Nota:** "4 burbujas" queda confirmado como "hasta 4 activas en la home"; el listado completo vive en la página de actividades.

---

### HU-C03 · Administración de actividades y cursos
**Como** administrador, **quiero** crear, editar, dar de baja y reactivar actividades (incluidos próximos cursos), **para** mantener la oferta del campus actualizada sin tocar código.

**Prioridad:** M · **Release:** v1 (⚠️ cursos con planilla: ver 11.4)

**Criterios de aceptación**
- [ ] Puedo crear una actividad con: título, descripción, imagen, tipo (actividad / curso), estado (activo/inactivo), orden y "destacada en home".
- [ ] Puedo editar y dar de baja una actividad; la baja es lógica (no borra datos históricos) y deja de mostrarse en el sitio.
- [ ] Puedo elegir qué 4 actividades activas aparecen en la home.
- [ ] Para un curso, puedo cargar: fecha/hora de inicio, horario, lugar, cupo, precio (si aplica) y si la inscripción está abierta.
- [ ] Los cambios se reflejan en el sitio sin deploy y quedan en la auditoría.
- [ ] La imagen se valida (tipo, tamaño y re-encode).

**Nota:** los campos exactos de curso y de la planilla hay que definirlos (ver ficha de datos).

---

### HU-C04 · Eventos del campus (público + administración)
**Como** visitante, **quiero** ver los próximos eventos del campus; **como** administrador, **quiero** cargarlos y editarlos, **para** difundir la agenda del campus.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La home muestra un carrusel de eventos activos (con flechas y scroll manual).
- [ ] La página `eventos.html` lista todos los eventos activos en formato de galería (imagen + título + fecha).
- [ ] El administrador puede crear, editar, dar de baja y reactivar eventos con: título, fecha/hora, lugar, descripción, imagen, estado y orden.
- [ ] Los eventos se ordenan por fecha y los que ya pasaron se pueden ocultar o marcar como históricos (⚠️ definir).
- [ ] La baja es lógica y queda registrada en auditoría.

---

### HU-C05 · Contacto, foto del dueño, CV y redes sociales
**Como** visitante, **quiero** ver los datos de contacto del campus y del dueño, **para** comunicarme o conocer su currículum; **como** administrador, **quiero** actualizar esas fotos, el CV y los links, **para** que la información esté vigente.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La sección "Informes e inscripciones" muestra el logo del campus y la foto del dueño, con el nombre "Reynaldo González".
- [ ] El nombre del dueño es un enlace a un **PDF de currículum** que abre en una pestaña nueva.
- [ ] El administrador puede subir o reemplazar el PDF (solo PDF, con límite de tamaño y validación de MIME).
- [ ] El administrador puede cambiar las fotos de la sección (⚠️ confirmar cuáles: logo y foto del dueño).
- [ ] El administrador puede editar teléfonos, WhatsApp, correo, dirección y horarios de atención.
- [ ] Cada ícono de red social lleva a la URL configurada; los links del footer usan la misma configuración.
- [ ] Los links de redes se abren correctamente y no hay íconos sin URL.
- [ ] El logo y el fondo del hero se gestionan en HU-V08; esta sección maneja las fotos de contacto.

---

### HU-C06 · Publicidad lateral compartida
**Como** administrador, **quiero** crear, editar y dar de baja burbujas de publicidad, **para** publicar los sponsors del club sin tocar código; **como** visitante, **quiero** verlas a un costado.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La franja lateral muestra las publicidades activas y se comparte entre el campus y la página del CIS (los mismos sponsors).
- [ ] El administrador puede crear una publicidad con: imagen, título, enlace, estado y orden.
- [ ] Se puede dar de baja una publicidad; deja de mostrarse y no se borran los datos.
- [ ] Las imágenes se validan y optimizan; el enlace se abre en nueva pestaña.
- [ ] No hay rotación automática; el orden lo define el administrador.
- [ ] En móvil la franja se convierte en carrusel horizontal.
- [ ] No se puede cargar publicidad sin imagen y enlace válido.

**Nota:** confirmar si "dar de baja" significa baja lógica o borrado definitivo. Propongo baja lógica.

---

## 4. Épica 2 — Club Independencia Star

### HU-V01 · Home del Club Independencia Star y menú
**Como** visitante, **quiero** ver la home del club con sus secciones y un menú coherente, **para** seguir los partidos, equipos y novedades.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] El hero del CIS **no tiene los dos botones** ("Últimas del club" y "Unite al club").
- [ ] No existe botón "Inscribite"; "Inscribirme" es un **ítem de menú** que lleva a la sección de datos de contacto / "Unirse" (⚠️ confirmar destino).
- [ ] El menú del CIS tiene un ítem por cada sección: **Inicio, Agenda, Actualidad, Equipos, Estadísticas, Inscribirme, Contacto** (⚠️ confirmar si "Partidos" sigue y si "Campus" queda como link de la marca).
- [ ] La home del CIS muestra: Agenda (próximos partidos), Actualidad, Equipos, Estadísticas, Unirse y Contacto, con los sponsors laterales.
- [ ] No hay ningún formulario de inscripción al club en la página.
- [ ] El acceso al campus se mantiene desde la marca / enlace "Campus" (⚠️ confirmar si va en el menú o fuera de él).

---

### HU-V02 · Agenda de próximos partidos
**Como** visitante, **quiero** ver los próximos partidos del club; **como** administrador, **quiero** cargarlos y editarlos, **para** que todos sepan cuándo juega el club.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La sección Agenda muestra solo partidos próximos, ordenados por fecha y hora, en zona horaria de Argentina.
- [ ] Campos: fecha/hora, rival, equipo/categoría, lugar, condición (local/visitante) y torneo (⚠️ confirmar campos).
- [ ] El administrador puede crear, editar y dar de baja partidos.
- [ ] Un partido dado de baja deja de mostrarse; los datos históricos no se pierden.
- [ ] No hay formulario público en la sección.
- [ ] Se puede editar desde el panel sin deploy y queda auditado.

**Nota:** confirmar si los eventos también van en esta agenda o si solo van los partidos. Confirmar si un partido jugado alimenta las estadísticas.

---

### HU-V03 · Actualidad (publicaciones) paginada
**Como** visitante, **quiero** ver las últimas publicaciones del club paginadas de 12 en 12, **para** seguir las novedades sin cargar la página; **como** administrador, **quiero** cargarlas con enlaces a Instagram, Facebook y YouTube, **para** no llenar la base de datos con videos y fotos.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La sección muestra publicaciones paginadas de **12 en 12**, con paginación funcional.
- [ ] No existen los chips/globos de filtro.
- [ ] Cada publicación guarda título, texto/resumen, fecha, tipo y URL de origen; **no** almacena fotos ni videos en la base.
- [ ] Fotos y videos provienen de Instagram/Facebook; los videos de YouTube. La vista muestra el embed oficial o, si el embed no está disponible, un enlace a la publicación original (⚠️ confirmar si es embed o solo enlace).
- [ ] El administrador puede crear, editar, publicar/despublicar y eliminar publicaciones (baja lógica).
- [ ] Si un post fue borrado o está privado, la tarjeta muestra un estado de error controlado y nunca rompe la página.
- [ ] Las imágenes/videos externos cargan de forma diferida.
- [ ] Los cambios quedan auditados.

**Nota:** la sección "Partidos completos" en YouTube de la versión anterior: confirmar si se mantiene como página anexa (ver HU-V09).

---

### HU-V04 · Nuestros equipos
**Como** visitante, **quiero** ver la foto y el nombre de cada equipo, **para** conocer las categorías del club; **como** administrador, **quiero** crear y editar equipos, **para** mantener la galería actualizada.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La sección "Nuestros equipos" muestra cada equipo activo con foto y título (por ejemplo "Sub 15", "Sub 20", "Primera").
- [ ] El administrador puede crear, editar, ordenar y dar de baja equipos; la baja es lógica.
- [ ] La foto se valida y optimiza; se puede reemplazar.
- [ ] Los equipos creados acá son los mismos que se usan en Estadísticas (no se duplican).
- [ ] Si hay muchos equipos, la grilla se adapta o pagina (⚠️ confirmar si home muestra todos o un subconjunto).
- [ ] El título del equipo es editable y se muestra debajo de la foto.

**Nota:** confirmar si las tarjetas de equipo enlazan a la página de estadísticas del equipo.

---

### HU-V05 · "Unirse" / Inscribirme (información presencial, sin formulario)
**Como** visitante, **quiero** encontrar los datos de contacto para inscribirme presencialmente, **para** coordinar una entrevista personal; **como** administrador, **quiero** mantener esos datos actualizados, **para** que la información sea correcta.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] La sección "Unirse" muestra los datos de contacto para la entrevista personal: WhatsApp, teléfono, dirección, horarios de atención y observaciones (⚠️ datos a confirmar).
- [ ] No hay campos de formulario, botón de envío ni creación de cuentas para visitantes.
- [ ] El ítem de menú "Inscribirme" lleva a esta sección (o a la de contacto, ⚠️ confirmar).
- [ ] El contenido se administra desde el panel (mismos datos de contacto globales).
- [ ] El enlace de WhatsApp/redes se abre correctamente.
- [ ] En móvil la sección es legible y sin scroll horizontal.

**Nota:** definir si "Inscribirme" va a esta sección o al bloque de Contacto; propongo unificarlos para no duplicar datos.

---

### HU-V06 · Estadísticas — sección pública y páginas por equipo
**Como** visitante, **quiero** ver un enlace por cada equipo y su detalle, **para** consultar jugadores, campeonatos y resultados.

**Prioridad:** M (pedido del cliente) · **Release propuesta:** v1 (Opción B)  
⚠️ **Impacto de plazo:** este módulo agrega esfuerzo y datos que hoy no existen.

**Criterios de aceptación**
- [ ] La sección "Estadísticas" del CIS muestra un enlace por cada equipo activo.
- [ ] Cada equipo tiene una página pública con:
  - lista de jugadores (⚠️ campos a confirmar: nombre, número, posición, etc.);
  - campeonatos vigentes del equipo;
  - partidos ganados y perdidos con sus fechas;
  - historial de campeonatos jugados y la posición final de cada uno.
- [ ] Los totales de ganados/perdidos se calculan automáticamente a partir de los partidos cargados.
- [ ] Si un equipo no tiene datos, muestra un estado vacío claro.
- [ ] La página es responsive y se puede acceder desde el menú "Estadísticas".
- [ ] No se publican datos personales de menores que no estén autorizados (⚠️ ver 11.7).

---

### HU-V07 · Estadísticas — administración desde el panel
**Como** administrador, **quiero** cargar equipos, jugadores, campeonatos, partidos y posiciones, **para** que las estadísticas públicas se actualicen sin tocar código.

**Prioridad:** M (pedido del cliente) · **Release propuesta:** v1 (Opción B)

**Criterios de aceptación**
- [ ] Puedo asignar jugadores a un equipo y editarlos (campos a confirmar).
- [ ] Puedo crear/editar un campeonato vigente o histórico y asociarlo a uno o varios equipos.
- [ ] Puedo registrar un partido con fecha, rival, resultado (ganado/perdido) y equipo/campeonato; el sistema suma los totales.
- [ ] Puedo registrar un campeonato histórico con la posición final del equipo.
- [ ] Se puede editar y dar de baja sin perder el historial.
- [ ] Todo queda auditado.
- [ ] Confirmar quién carga los datos: ¿los dos administradores, o cada equipo/coach necesita su propio usuario? (⚠️ si es lo segundo, cambia el modelo de roles).

**Nota:** no confundir con estadísticas individuales de puntos, aces o bloqueos: eso no está pedido en este mensaje. Si se quiere, es otra HU.

---

### HU-V08 · Imágenes principales del campus y del CIS editables
**Como** administrador, **quiero** actualizar el logo y la imagen de fondo de la franja principal del campus, y el logo, escudo y fondo de la subpágina del CIS, **para** mejorar la presentación sin pedir cambios al desarrollador.

**Prioridad:** M · **Release:** v1  
**Decisión del cliente (2026-12-22):** el logo y el fondo del hero del campus se editan desde el panel, igual que en el CIS. Esto reemplaza la restricción anterior.

**Criterios de aceptación**
- [ ] El panel permite reemplazar el logo y la imagen de fondo de la franja principal del campus.
- [ ] El panel permite reemplazar el logo, el escudo y la imagen de fondo de la subpágina del CIS.
- [ ] Los cambios se ven en el campus y en el bloque de acceso/home del CIS según corresponda.
- [ ] Las imágenes se validan (MIME, tamaño, dimensiones) y se re-encoden.
- [ ] Queda auditoría de quién cambió cada imagen.
- [ ] El cambio no requiere deploy ni tocar código.

---

### HU-V09 · Partidos completos en YouTube (⚠️ a confirmar)
**Como** visitante, **quiero** ver los partidos completos del club, **para** verlos cuando quiera.

**Prioridad:** S · **Release:** a confirmar  
**Condición:** el cliente no lo mencionó en el último feedback. El secretario lo había pedido. Confirmar si se mantiene la página "Partidos" o si los videos completos van dentro de Actualidad.

**Criterios de aceptación (si se confirma)**
- [ ] Lista de videos de YouTube con título, fecha/fecha y embeds; paginación.
- [ ] El administrador agrega/edita/da de baja los links.
- [ ] No se almacenan videos propios.

---

## 5. Épica 3 — Acceso y administración

### HU-A01 · Login en `/logincampus`
**Como** administrador, **quiero** iniciar sesión en una ruta no listada, con protección contra fuerza bruta, **para** cargar contenido de forma segura.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] El login está en `https://<dominio>/logincampus`.
- [ ] No hay enlace visible a esa ruta en el sitio público; la página no se indexa.
- [ ] Hay 2 cuentas de administrador para el cliente (dueño + designado). El desarrollador mantiene acceso técnico al servidor; no es un tercer panel de contenido para el cliente.
- [ ] Las contraseñas se almacenan con hash (bcrypt/argon2) y se exige contraseña fuerte.
- [ ] Hay rate limit y bloqueo temporal tras intentos fallidos; se registra el intento.
- [ ] MFA (TOTP) obligatorio o recomendado para los administradores (⚠️ confirmar).
- [ ] Hay cierre de sesión y la sesión protege todas las rutas del panel.
- [ ] No existe registro público de usuarios.

**Nota:** la ruta oculta **no** es una medida de seguridad suficiente. La protección real es combinación de 2FA + rate limit + bloqueo + auditoría + WAF/Cloudflare. Si el cliente quiere, se puede usar Cloudflare Access/VPN como capa extra.

---

### HU-A02 · Roles, cuentas y gestión de usuarios
**Como** técnico, **quiero** administrar cuentas y permisos, **para** que solo las personas autorizadas accedan y el mantenimiento no dependa de una cuenta de contenido.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] Existen roles: Administrador (contenido, 2 cuentas del cliente) y Técnico (dev, acceso al servidor).
- [ ] Los administradores no pueden crear/borrar usuarios ni cambiar contraseñas de otros.
- [ ] El técnico puede crear, desactivar y resetear cuentas.
- [ ] El cliente solo recibe sus dos cuentas de administrador; no tiene root ni acceso al panel técnico.
- [ ] Los visitantes no pueden registrarse ni obtienen cuentas.
- [ ] Un administrador desactivado pierde acceso inmediatamente.
- [ ] Los dos administradores tienen los mismos permisos de contenido (⚠️ confirmar si necesitan roles distintos).

---

### HU-A03 · Auditoría y validación de archivos
**Como** administrador, **quiero** ver quién creó, editó o dio de baja cada contenido, **para** tener control; **como** técnico, **quiero** que las subidas sean seguras.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] Se registra usuario, acción, entidad, fecha/hora y datos antes/después (mínimo: quién y qué).
- [ ] El registro no se puede editar desde el panel.
- [ ] Los administradores pueden consultar la auditoría (⚠️ confirmar si solo el dueño o ambos).
- [ ] Se validan imágenes y PDF por MIME real, extensión, tamaño y dimensiones; se re-encoden las imágenes.
- [ ] Los archivos se guardan con nombre aleatorio y no se permite ejecutar código.
- [ ] Se rechazan archivos no permitidos con un mensaje claro.

---

## 6. Épica 4 — Cursos y planilla de anotados (⚠️ conflicto con "sin formularios")

El cliente pidió que las burbujas de actividades puedan ser próximos cursos y que el visitante pueda "anotarse en una planilla" que luego se descarga desde el panel.  
**Esto implica un formulario público**, que contradice la regla anterior de "nada de formularios". **Hay que confirmar** si se hace:

- **Opción A:** formulario público **solo para cursos**, con protección antispam (honeypot, rate limit y, si se puede, captcha), y la inscripción al club sigue siendo presencial.
- **Opción B:** no hay formulario; la burbuja del curso muestra un enlace/QR para anotarse por WhatsApp o en el campus. No hay planilla descargable desde el panel.
- **Opción C:** planilla externa (Google Forms/Sheets) embebida/enlazada; el panel solo muestra el enlace. No se integra al sistema.

**Recomendación:** A, con datos mínimos y protección; o C para no cargar al sistema con datos personales. **No** habilitar formularios abiertos sin antispam.

### HU-K01 · Preinscripción a cursos (si se aprueba Opción A)
**Como** visitante, **quiero** anotarme en un curso, **para** reservar mi lugar sin ir primero al campus.

**Prioridad:** S · **Release:** v1.1 (o v1 si se acepta el cambio de alcance)

**Criterios de aceptación**
- [ ] Solo se muestra el formulario en cursos con "inscripción abierta".
- [ ] Campos mínimos: nombre, teléfono/WhatsApp, curso, edad y tutor si es menor (⚠️ definir).
- [ ] Consentimiento explícito de uso de datos; almacenamiento mínimo.
- [ ] Protección antispam: honeypot + rate limit + captcha/Cloudflare.
- [ ] Confirmación en pantalla; no envía mails automáticos (⚠️ confirmar).
- [ ] El envío queda registrado con fecha y curso.
- [ ] No requiere crear cuenta.

### HU-K02 · Planilla y exportación de anotados
**Como** administrador, **quiero** ver los anotados de cada curso y descargar la planilla, **para** gestionar la inscripción presencial.

**Prioridad:** S · **Release:** v1.1

**Criterios de aceptación**
- [ ] Listado por curso con fecha de anotación y estado.
- [ ] Descarga en CSV/Excel compatible con planilla de cálculo.
- [ ] Se puede filtrar por curso y rango de fechas.
- [ ] Solo administradores autenticados acceden.
- [ ] Registro de auditoría de quién descargó.

---

## 7. Épica 5 — Infraestructura, CI y seguridad

### HU-I01 · Repositorio GitHub privado y CI
**Como** equipo, **quiero** un repo privado con CI, **para** asegurar que cada cambio pase tests, estilo y auditoría de dependencias.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] Repo privado en GitHub; el cliente/dev tienen acceso acordado.
- [ ] GitHub Actions corre en cada PR: tests, lint (Pint) y `composer audit`.
- [ ] Los tests corren con SQLite y al menos una BD PostgreSQL (o se define en el SOP).
- [ ] Secrets fuera del repo; `.env.example` documentado.
- [ ] Rama `main` protegida: no se mergea sin CI verde.
- [ ] Se define versión de PHP: producción 8.5.13, local 8.4.27 (⚠️ definir estándar y compatibilidad).

**Nota:** el repo lo crea el cliente; necesitamos URL y acceso. Falta ver el SOP para no duplicar criterios.

### HU-I02 · Staging, CI/CD y producción (diferida)
**Como** técnico, **quiero** staging y despliegue continuo en el Proxmox casero, **para** desplegar sin riesgo; la infraestructura de producción se define después.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] Staging en una VM del Proxmox casero, con URL y HTTPS.
- [ ] GitHub Actions ejecuta tests y deploy a staging con credenciales mínimas.
- [ ] El deploy es reproducible y está documentado; no se hace a mano sobre archivos.
- [ ] El staging tiene base de datos propia y no toca datos de producción (cuando exista).
- [ ] La decisión de hosting de producción (VM/VPS/dedicado), dominio y SLA queda diferida; no bloquea las HUs.
- [ ] Cuando se defina producción, se aplican backups fuera del servidor, monitoreo y Cloudflare (ver HU-I03).

**Nota:** no se compra ni se contrata infraestructura de producción por ahora. El Proxmox casero se usa para CI/CD y staging; las VM/dedicado se retoman más adelante.

### HU-I03 · Protección contra fuerza bruta, abuso y DDoS
**Como** técnico, **quiero** endurecer el servidor y la aplicación, **para** evitar accesos no autorizados y caídas por ataques.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] SSH solo con llaves; contraseña deshabilitada; firewall; fail2ban para SSH y servicios expuestos.
- [ ] Rate limiting en login y en endpoints públicos; bloqueo temporal; logs.
- [ ] 2FA para administradores (si se confirma).
- [ ] Cloudflare (o equivalente) como proxy/WAF; protección DDoS del proveedor; reglas de rate limit.
- [ ] Headers de seguridad, HTTPS, cookies seguras, sin debug en producción.
- [ ] Validación y re-encode de archivos; almacenamiento fuera del alcance ejecutable.
- [ ] Backup y restauración probada; secretos en `.env`; sin `.env` en repo.
- [ ] No se depende de que la URL `/logincampus` sea secreta.

**Nota:** la mitigación de DDoS se hace en infraestructura/WAF; un formulario o código no puede absorber un ataque de gran volumen.

### HU-I04 · Manual, capacitación y traspaso
**Como** administrador, **quiero** recibir capacitación y un manual, **para** operar el sitio sin depender del desarrollador.

**Prioridad:** M · **Release:** v1

**Criterios de aceptación**
- [ ] Manual de uso del panel (actividades, eventos, publicaciones, equipos, estadísticas, cursos, publicidad, contacto, CV, redes).
- [ ] Manual técnico de despliegue, backups y restauración.
- [ ] Una capacitación para los dos administradores (1–2 h), en presencial o video.
- [ ] Lista de contactos y responsables de cada área.
- [ ] Acta de entrega y deuda conocida.

---

## 8. Requerimientos no funcionales

- **Responsive** de 360 a 1920 px; navegadores actuales (Chrome, Edge, Firefox, Safari). Brave se comporta como Chrome con Shields; evitar clases `ad-*`.
- **Rendimiento:** Actualidad paginada de 12; embed de redes/YouTube externo; imágenes optimizadas; carga diferida.
- **Seguridad:** sin registro público; CSRF, XSS, validación de archivos, rate limit, HTTPS, backups, auditoría, MFA para administradores.
- **Privacidad:** datos de menores, autorización de imagen, quién es responsable de los datos, política de privacidad.
- **Disponibilidad:** backups, monitoreo, SLA de mantenimiento definido en el SOW.
- **SEO técnico:** títulos, meta descripciones, sitemap, datos estructurados, dominio propio; **no** se garantiza el primer puesto de Google.
- **Accesibilidad:** foco visible, contraste, alt, navegación por teclado en menús y formularios.
- **Compatibilidad con el servidor:** PHP 8.5; PostgreSQL 18 en producción (Ubuntu 26.04); local PHP 8.4.27; acordar estándar.
- **No** se almacenan fotos/videos propios en Actualidad; solo links/embeds.
- **No** hay formularios públicos de inscripción al club; solo cursos si se aprueba.
- **Capacidad:** acordado: **2 cuentas de administrador y hasta 1.000 visitantes por mes**. No hay registro de visitantes ni usuarios públicos. Sin WebSockets en v1. La arquitectura actual (Nginx + PHP-FPM + PostgreSQL + CDN/caché) está holgada para ese volumen; si el tráfico crece, se escala verticalmente el Cloud Server y, si hace falta, se suma Redis.
- **Seguridad — inyección SQL:** todas las consultas mediante Eloquent/Query Builder con bindings; prohibido concatenar input en SQL; validación; errores SQL no expuestos; usuario de BD con privilegios mínimos; pruebas automáticas con payloads de inyección; si el SOP lo exige, pruebas OWASP.
- **CI/CD:** CI con GitHub Actions; producción en Cloud Server DonWeb; CD del prototipo en `cis-for.sytes.net`. `main` sin branch protection por GitHub Free (ADR-003).

---

## 9. Fuera de alcance de v1 (a confirmar)

- Cursos y planilla de inscripción (pasan a v1.1; las actividades de v1 pueden anunciar cursos próximos sin formulario).
- Preinscripción a cursos por la web (si se elige la opción B o C).
- Pagos online, cuotas, membresías.
- App móvil nativa.
- Multi-club / multi-campus (salvo que el cliente diga que habrá más clubes).
- Chat, comentarios, mensajería en tiempo real.
- Subida de fotos/videos propios para Actualidad (se usan IG/FB/YouTube).
- Edición de video en servidor.
- "Primer puesto en Google" y mitigación de phishing de terceros.
- Hosting activo-activo híbrido con base local (no es viable; se ofrece backup/restore).
- Compra/migración a la infraestructura de producción (VM/VPS/dedicado) y correo/casillas: diferidos; se cotizan aparte.
- Carga de contenido por el desarrollador.

---

## 10. Estimación de esfuerzo (orientativa, para priorizar)

| Bloque | Horas |
|---|---:|
| Campus público + admin de actividades/eventos/publicidad/contacto/CIS | 80–95 |
| CIS público + admin (Actualidad, agenda, equipos, unirse) | 50–65 |
| Login, roles, auditoría, validación de archivos | 20–25 |
| Estadísticas (público + admin) | 40–55 |
| Cursos + planilla (si se aprueba) | 20–30 |
| CI, deploy, hosting, seguridad, backups | 20–30 |
| QA, documentación, capacitación | 25–35 |
| **Total estimado** | **255–335 h** |

**Decisión (2026-12-23):** se elige la **Opción B**: v1 con Estadísticas, cursos/planilla en v1.1 y plazo estimado de 2,5 meses. Si el cliente quisiera cursos/planilla en v1, se revisa el plazo y el precio. La opción completa (estadísticas + cursos) quedó estimada en 3 meses.

No cierres el SOW con el precio anterior (4–5 M) sin revisar este alcance: se agregan del orden de **60–100 h** respecto del alcance original.

---

## 11. Decisiones y datos que faltan

### Bloqueantes para cerrar HUs
1. **Menús finales** de campus y CIS. Propuesta:
   - Campus: Inicio · Actividades · Eventos · Contacto.
   - CIS: Inicio · Agenda · Actualidad · Equipos · Estadísticas · Inscribirme · Contacto.
   ¿Se mantiene la página "Partidos / videos completos"? ¿"Campus" va en el menú del CIS o solo en la marca?
2. **Cuentas:** ¿los dos usuarios son solo de contenido y el dev tiene un tercer usuario técnico, o el dev entra por servidor? ¿Mismos permisos para los dos administradores?
3. **Login:** confirmar `/logincampus`; ¿MFA obligatorio? ¿Quién resetea contraseñas? ¿Cloudflare Access/VPN o solo 2FA?
4. **Cursos/planilla:** ¿formulario online (Opción A), link a WhatsApp (B) o Google Forms (C)? Si es A: campos, cupo, consentimiento, antispam, responsable de datos.
5. **Estadísticas:** resuelto: incluidas en v1 (Opción B). Agenda y Estadísticas comparten `matches` (mismo partido; la Agenda usa programados y Estadísticas usa jugados). Falta definir campos de jugador, quién carga y frecuencia.
6. **Imágenes editables:** **resuelto** (2026-12-22): logo y fondo del campus y logo/escudo/fondo del CIS se editan desde el panel. Falta confirmar si el logo de Contacto es el mismo archivo y cuáles fotos de Contacto se cambian.
7. **Imagen y datos de menores:** autorizaciones de padres/tutores; ¿se publican nombres completos en jugadores/posiciones? ¿Quién es el responsable de datos?
8. **Actualidad:** ¿embed oficial de IG/FB/YouTube o solo enlace? ¿Son cuentas públicas? ¿Cómo se cargan las publicaciones? ¿Se usa una portada?
9. **Partidos completos:** ¿queda la página? ¿Dónde va en el menú?
10. **Hosting/CI-CD:** resuelto: Cloud Server DonWeb 2 vCPU / 2 GB / 20 GB, Ubuntu 26.04, PHP 8.5, PostgreSQL 18 y dominio con HTTPS; CI en GitHub Actions y CD del prototipo. Branch protection no disponible en GitHub Free (ADR-003). SLA pendiente.
11. **Repo/CI:** resuelto: repo privado `SixtoServian/reynaldogonzalez`; CI con PHP 8.5, Node 22, SQLite y PostgreSQL. `serg2336` fue agregado como colaborador. `main` sin protección técnica (ADR-003).
12. **SOP:** pasarlo para leerlo e integrar lo que ya esté decidido.
13. **Contenido inicial:** quién carga, cuándo, quién entrena a los administradores, fecha de lanzamiento.
14. **Precio y plazo:** revalidar el SOW por el alcance agregado.
15. **Nomenclatura:** el cliente dice "administrador"; el dev había pedido "operador". Propongo "Administrador" (contenido) y "Técnico" (dev) o confirmar.
16. **Capacidad:** acordado: 2 cuentas de administrador y hasta 1.000 visitantes por mes; sin cuentas de visitante ni registro público. No se garantiza un número de visitantes concurrentes.

### Documentos a completar por el cliente
1. **Ficha de datos del campus y del CIS** (nombres, contactos, redes, CV, fotos, autorizaciones).
2. **Ficha de equipos, jugadoras, campeonatos y resultados** (incluye si se publican nombres y qué campos).
3. **Ficha de cursos** (datos del curso, campos de la planilla, cupo, si hay formulario, responsable).
4. **Ficha de publicaciones/redes** (cuentas, si son públicas, quién publica, qué se puede embeber).
5. **SOP** existente.
6. **Decisiones de hosting, dominio y repo** (proveedor, quién paga, accesos).
7. **Autorizaciones de imagen de menores / política de datos**.

Ver la ficha concreta en `docs/05-ficha-datos-cliente.md`.

---

## 12. Próximos pasos

1. El cliente/dev completa la ficha y responde las decisiones de la sección 11.
2. Se cierran las HUs (v1 / v1.1) y se actualiza el SOW con alcance, precio, plazo y condiciones.
3. Se crea/recibe el repo privado y el SOP.
4. Se firma el SOW y se paga el anticipo.
5. Recién ahí: setup del proyecto, CI, base de datos y primeras HUs.

**No programar todavía.**
