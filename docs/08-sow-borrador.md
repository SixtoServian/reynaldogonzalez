# SOW — Campus de Vóley Reynaldo González / Club Independencia Star

**Proveedor:** Sixto Servian (razón social y CUIT a completar)  
**Cliente:** Campus de Vóley Reynaldo González / Club Independencia Star (razón social y CUIT a completar)  
**Proyecto:** Sitio web del Campus de Vóley Reynaldo González y sección Club Independencia Star  
**Fecha:** 2026-12-23  
**Versión:** 0.4 — para firma  
**Estado:** Versión para imprimir y completar a mano. Pago recibido; Opción B seleccionada; el cliente no requiere factura. Los campos legales, de contacto, montos/fechas, valor de dominio y firma se completan en la copia impresa.

> Documento para el cliente. El alcance de referencia es el prototipo aprobado v2.1, el backlog v0.3 y el MER v0.2.  
> Los campos con líneas en blanco se completan a mano en la copia impresa; no se cargan en el repositorio.

---

## 1. Partes

**Proveedor:** Sixto Servian  
CUIT / condición fiscal: ________________________________________  
Domicilio / contacto: __________________________________________  
Email: sixtoservian@gmail.com  
Teléfono: ____________________

**Cliente:** Campus de Vóley Reynaldo González / Club Independencia Star  
CUIT / condición fiscal: ________________________________________  
Domicilio: Formosa, Argentina — dirección a completar: __________________  
Email / teléfono: ________________________________________________

**Representante del cliente para aprobaciones:** Reynaldo González (a confirmar)

## 2. Antecedentes y objetivo

El Campus de Vóley Reynaldo González y el Club Independencia Star no tienen todavía una presencia digital propia. El proyecto crea ese canal: información institucional, actividades, eventos, contacto, y la vida del club (agenda, actualidad, equipos, estadísticas e información para inscribirse).

El sitio está pensado para operar con **dos cuentas de administrador** del club, sin que el cliente necesite acceder al servidor ni al repositorio. El proveedor administra la infraestructura, los respaldos y las actualizaciones técnicas.

**Objetivo de la primera etapa:** publicar el sitio con el contenido y las secciones acordadas, con panel de administración, HTTPS, backups y soporte de mantenimiento.

## 3. Alcance

### 3.1 Alcance v1 acordado — Opción B

El alcance v1 comprende la base común y el módulo de Estadísticas. Cursos y planilla de inscripción quedan para v1.1 y no están incluidos en este SOW. El plazo estimado es de 2,5 meses desde la firma, el pago recibido y la disponibilidad de contenido.

Quedan descartadas para este SOW las opciones A (sin Estadísticas) y C (con cursos/planilla en v1). Si el cliente las requiere, se cotiza el cambio.

### 3.2 Base común del alcance v1

**Campus público**

- Inicio.
- Actividades: hasta 4 burbujas activas, editables; pueden incluir cursos próximos.
- Eventos.
- Contacto: foto del dueño, enlace al CV en PDF y redes sociales administradas desde el panel.
- Menú: Inicio, Actividades, Eventos, Contacto.

**Sección Club Independencia Star (CIS)**

- Inicio y menú: Inicio, Agenda, Actualidad, Equipos, Estadísticas, Inscribirme, Contacto. Estadísticas está incluida en v1.
- Agenda: próximos partidos, editable.
- Actualidad: publicaciones paginadas de 12 por página, sin filtros; fotos/videos desde Instagram, Facebook o YouTube mediante enlaces/embeds; no se alojan fotos ni videos propios en el servidor.
- Equipos: foto y título (Sub 15, Sub 20, etc.), CRUD.
- Inscribirme: enlace a la información de contacto/unirse. No hay formulario público de inscripción al club; la inscripción sigue siendo presencial.
- Contacto.
- Sin los dos botones del hero que se pidió quitar.

**Panel de administración**

- Dos cuentas de administrador para el cliente; no recibe root del servidor.
- Login con usuario y contraseña; el acceso no depende de una URL secreta.
- CRUD de actividades, eventos, publicidades, publicaciones de Actualidad, agenda, equipos, contacto, redes y CV.
- Los datos de contacto (email, teléfono, WhatsApp, dirección y horario) son editables desde el panel.
- Publicidades compartidas entre Campus y CIS, con vigencia, orden y enlace.
- Edición de logo y fondo del hero del Campus, y logo/escudo/fondo del CIS desde el panel, según lo acordado.
- Administración de las imágenes locales permitidas (hero/central, logos, foto del dueño, CV y banners de publicidad) con validación de tipo, peso y dimensiones; almacenamiento fuera de rutas ejecutables.
- Auditoría de acciones de los administradores.

**Técnico**

- Laravel 13, PHP 8.5, Blade, Tailwind, Vite, Nginx, PostgreSQL 18.
- CI para tests, estilo, auditoría de dependencias y build de assets.
- Deploy del prototipo y preparación de staging/producción.
- HTTPS con certificado y renovación automática.
- Backups y monitoreo según la sección 5.

### 3.3 Estadísticas — incluida en v1

- Enlace por cada equipo activo desde la sección Estadísticas.
- Jugadores, campeonatos vigentes, partidos ganados/perdidos con fechas.
- Historial de campeonatos con posición final.
- Carga administrativa de datos; definición de campos, responsables y frecuencia pendiente de la ficha del cliente.

### 3.4 Cursos y planilla — v1.1 (no incluida en v1)

- Sección de cursos/próximos cursos con planilla de inscripción.
- Modalidad, campos, cupo y responsable de datos a definir.
- No se incluye formulario público de inscripción sin aprobación expresa y análisis de datos de menores.
- En v1, las actividades pueden anunciar cursos próximos dentro de las 4 burbujas; no hay formulario ni planilla asociada.

### 3.5 No incluye

- Inscripción online al club, cuotas, pagos y membresías.
- Formulario público de preinscripción a cursos mientras no se apruebe.
- Módulo de cursos con planilla de inscripción (v1.1; la v1 puede anunciar cursos próximos dentro de las 4 burbujas).
- App móvil, multi-club, chat, comentarios o mensajería en tiempo real.
- WebSockets en v1. El sitio es de contenido y no necesita tiempo real.
- 2FA obligatorio para administradores (no incluido en v1); se puede incorporar como mejora posterior.
- Subida de fotos/videos propios para Actualidad; se usan enlaces/embeds de IG, Facebook y YouTube.
- Almacenamiento local de fotos/videos de actividades, eventos, equipos o Actualidad. Solo se almacenan localmente hero/central, logos, foto del dueño, CV y banners de publicidad; el resto se enlaza desde redes. Si el cliente pide alojar más medios, se renegocia almacenamiento y costo.
- Email/casillas y configuración de correo; se cotizan aparte.
- Compra, registro o renovación del dominio; el dominio queda a nombre del cliente.
- Carga de contenido, diseño de banners/publicidades y gestión comercial de sponsors.
- Servidor dedicado exclusivo (se cotiza aparte si el cliente lo requiere).
- Garantizar un número de visitantes concurrentes. El supuesto es de 2 cuentas de administrador y hasta 1.000 visitantes por mes; no hay cuentas de visitante ni registro público. Si el tráfico crece, se escala y se cotiza el cambio.
- Cambios de alcance sin presupuesto y aprobación escrita.

### 3.6 Anexos de alcance

- Prototipo aprobado v2.1.
- Backlog de HUs v0.3.
- MER y diccionario de datos (documento técnico; anexo).
- Ficha de datos del cliente (a completar).
- Política de privacidad y autorizaciones de imagen (a completar).

## 4. Entregables

| Entregable | Contenido | Condición |
|---|---|---|
| Sitio público Campus | Secciones del alcance, responsive, HTTPS | Al aprobar la etapa |
| Sección CIS | Agenda, Actualidad, Equipos, Inscribirme, Contacto y Estadísticas | Al aprobar la etapa |
| Panel de administración | Dos cuentas, CRUD y edición de imágenes | Al aprobar la etapa |
| Documentación | Manual de administración y operación técnica | Antes del lanzamiento |
| Capacitación | Sesión remota para los administradores | Antes del lanzamiento |
| Deploy y CI/CD | Servidor, dominio, certificado y despliegue automatizado | Al lanzamiento |
| Backups y monitoreo | Política y controles operativos | Antes del lanzamiento |

## 5. Hosting, dominio, correo, backups y soporte

- **Hosting:** VM administrada por el proveedor, 2 vCPU / 2 GB RAM / 20 GB de disco, con Ubuntu, Nginx, PHP 8.5 y PostgreSQL 18. El cliente no recibe root; el proveedor conserva el acceso técnico.
- **Dominio:** `reynaldogonzalez.com.ar`, con `www`; titularidad y registro a nombre del cliente. La configuración de DNS/SSL se factura como servicio único.
- **HTTPS:** certificado Let's Encrypt con renovación automática.
- **Backups:** se incluye el backup semanal del proveedor de infraestructura y se implementa backup diario de la base de datos y de la configuración del sitio. Frecuencia, retención, destino fuera del servidor y prueba de restauración se definen antes del lanzamiento.
- **Monitoreo:** disponibilidad y errores básicos; alertas y SLA a definir.
- **Correo:** no incluido. Si el cliente lo pide, se cotiza y configura aparte.
- **Soporte:** horario y tiempo de primera respuesta a definir. No incluye guardia 24/7 salvo acuerdo aparte.

## 6. Supuestos

- El cliente entrega textos, fotos, logos, CV, redes, datos de contacto y autorizaciones en las fechas acordadas.
- El cliente designa dos administradores y un responsable de aprobaciones.
- El contenido, el dominio y las autorizaciones de imagen y datos son responsabilidad del cliente.
- El sitio tiene dos cuentas de administrador. La capacidad prevista es de hasta **1.000 visitantes por mes**, sin cuentas de visitante ni registro público. No se garantiza un número de visitantes concurrentes; si el tráfico crece, se escala.
- Sin WebSockets en v1.
- Las fotografías y videos de Actualidad, actividades, eventos y equipos se publican mediante embeds o enlaces de redes. Solo hero/central, logos, contacto, CV y banners de publicidad se almacenan localmente.
- Los datos de contacto son editables desde el panel.
- El cliente no recibe acceso al repositorio ni root del servidor; recibe el producto y los accesos de administrador.
- El presupuesto se basa en este SOW; todo cambio se cotiza por escrito.

## 7. Responsabilidades

### Proveedor

- Desarrollar, documentar, testear, desplegar y capacitar según el alcance.
- Implementar medidas de seguridad razonables: validación, CSRF/XSS, control de acceso, HTTPS, backups y actualizaciones.
- Administrar la infraestructura contratada y comunicar riesgos.
- Informar cambios de alcance, fechas y condiciones.

### Cliente

- Designar administradores, responsable de contenido y canal de aprobación.
- Entregar contenido, accesos y autorizaciones a tiempo.
- Revisar y aprobar hitos por escrito.
- Gestionar autorizaciones de imagen, datos de menores y política de privacidad.
- Realizar los pagos acordados.
- No pedir cambios fuera de alcance sin acuerdo escrito.

## 8. Cronograma

| Hito | Plazo estimado | Condición |
|---|---|---|
| Pago recibido | Ya recibido | Registrar monto y fecha |
| Firma | Día 0 | Inicio del proyecto |
| Entrega de contenido y datos | Semanas 1–2 | A cargo del cliente |
| Aprobación de staging | Semana 7–9 | Según avance y contenido |
| Lanzamiento | Semana 10–12 | Según avance y contenido |
| Garantía | 60 días | Desde el lanzamiento |

Los plazos se cuentan desde la firma, el pago recibido y la disponibilidad de contenido y accesos. Los atrasos del cliente corren el cronograma. El alcance v1 (Opción B) estima 2,5 meses, a confirmar con el cliente.

## 9. Precio y forma de pago

### 9.1 Desarrollo

- **Alcance acordado:** Opción B (base + Estadísticas; cursos/planilla en v1.1).
- **Precio de desarrollo:** ARS ____________________ (monto abonado; a completar).
- **Forma de pago:** pago recibido; saldo a confirmar (si el pago cubre el desarrollo, saldo 0).
- **Facturación:** el cliente manifestó que no requiere factura. Se deja constancia de que ello no modifica las obligaciones fiscales del proveedor.
- **Moneda y ajuste:** ARS; cláusula de actualización a definir.

### 9.2 Servicios recurrentes

- **Alojamiento administrado y mantenimiento de infraestructura:** ARS **100.000 por mes** (a confirmar), para la VM de 2 vCPU / 2 GB / 20 GB. Incluye actualizaciones del sistema, backups, monitoreo básico, SSL y soporte de infraestructura. No incluye cambios funcionales ni nuevas secciones.
- **Configuración de dominio/DNS/SSL:** ARS ____________________ (a completar en la copia impresa).
- **Correo:** no incluido; se cotiza aparte.
- **Dominio:** registro/renovación a nombre del cliente; costo y gestión a definir.
- **Modificaciones fuera de alcance:** ARS __________ por hora, mínimo 1 hora, presupuesto previo.
- El alojamiento es un **servicio**, no la venta de un servidor físico. El servidor puede compartir hardware con otros servicios del proveedor; un servidor dedicado exclusivo se cotiza aparte.

## 10. Contenido, propiedad, privacidad y menores

- El contenido, la marca y el dominio pertenecen al cliente.
- El código y la documentación técnica se rigen por las condiciones que se acuerden por escrito; el cliente recibe una licencia de uso mientras mantenga el servicio. La entrega o transferencia del código se puede negociar aparte.
- El cliente es responsable de los datos personales y de las autorizaciones de imagen de menores.
- El sitio no publica formularios de inscripción al club. Si se aprueba un formulario de cursos, se definen responsable, consentimiento, retención y antispam antes de implementarlo.
- Política de privacidad y términos: a completar por el cliente y el proveedor.

## 11. Garantía y soporte

- **Garantía:** 60 días desde el lanzamiento por bugs del alcance contratado.
- **No cubre:** cambios de alcance, contenido, mal uso, terceros, infraestructura del cliente o modificaciones hechas por terceros.
- **Soporte:** horario, primera respuesta y horas incluidas a definir.
- **Urgencias:** a definir; no incluye 24/7 salvo acuerdo aparte.
- **SLA de hosting:** a definir.

## 12. Aceptación y firma

- El prototipo v2.1 y el backlog v0.3 son la línea base de alcance.
- Cada hito se acepta por escrito (email o acta).
- Si no hay respuesta en ______ días, se coordina una nueva fecha; no se presume aceptación silenciosa.
- El lanzamiento se considera aceptado al ser verificado en producción y transcurridos ______ días sin observaciones críticas.

**Proveedor:** ______________________ Firma: __________ Fecha: ______  
**Cliente:** ________________________ Firma: __________ Fecha: ______

---

## Anexos

- A. Prototipo aprobado v2.1.
- B. Backlog de HUs v0.3.
- C. Ficha de datos del cliente.
- D. Política de privacidad y autorizaciones.
- E. Plan de deploy / SLA / backups (a completar).
- F. MER y diccionario de datos (documento técnico).
