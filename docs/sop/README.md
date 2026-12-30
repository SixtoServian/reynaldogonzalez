# SOP — Desarrollo, documentación, seguridad y operación de proyectos

**Versión:** 1.0 · **Fecha:** 2026-12-22  
**Dueño del documento:** [Nombre del dueño de la empresa]  
**Estado:** activo  
**Uso:** **interno de la empresa.** No compartir con clientes ni incluir en repositorios que se entreguen al cliente.  
**Base:** `Playbook_Metodologia.md`, experiencia del proyecto Campus de Vóley / Club Independencia Star, auditoría del Proxmox casero y práctica de reventa de hosting.

> **Regla de oro:** no se escribe código de producto hasta que la documentación de la Fase 2 esté cerrada y el SOW esté firmado.  
> **Regla de alcance:** si no está en una HU aprobada o en el SOW, no está en el proyecto.  
> **Regla de seguridad:** la seguridad se aplica en el servidor; no existe “ocultar el botón” ni “ofuscar el código” como protección.

---

## 0. Cómo usar este SOP

1. Para **cada proyecto nuevo**, copiar esta carpeta (`docs/sop/`) dentro del proyecto o mantener una copia en el repositorio central de la empresa.
2. Completar [01-alta-proyecto.md](01-alta-proyecto.md) antes de cotizar.
3. Escribir el brief y el backlog de HUs.
4. Completar [05-checklist-fase-2.md](05-checklist-fase-2.md). **No codificar hasta cerrarla.**
5. Usar [02-HU.md](02-HU.md) para registrar cada historia.
6. Usar [04-SOW.md](04-SOW.md) para la propuesta al cliente y [03-ADR.md](03-ADR.md) para decisiones técnicas.
7. Usar [06-onboarding-colaborador.md](06-onboarding-colaborador.md) cuando se suma alguien.
8. Usar [08-relevamiento-tecnico.md](08-relevamiento-tecnico.md) para revisar servidores, VMs y backups.
9. Usar [10-README-proyecto.md](10-README-proyecto.md) como base del README del proyecto.
9. Al terminar el proyecto, actualizar este SOP con las lecciones aprendidas.

**Orden de lectura para un colaborador que se suma:**

1. Este SOP.
2. El `README.md` del proyecto.
3. El brief y el backlog de HUs.
4. Los ADR y el MER.
5. El prototipo aprobado.
6. La HU asignada y sus enlaces.
7. La política de seguridad (sección 9).

Si algo no está escrito, el colaborador debe preguntar y **actualizar la documentación**. No se trabaja con contexto que solo vive en la cabeza de una persona.

---

## 1. Propósito, alcance y principios

### 1.1 Propósito

Definir cómo se relevan, documentan, diseñan, desarrollan, prueban, despliegan y mantienen los proyectos de la empresa, de modo que:

- cualquier colaborador pueda entender un proyecto que no hizo;
- el cliente sepa qué compra, qué recibe y qué no;
- el código sea seguro, mantenible y repetible;
- el negocio pueda crecer sin depender de la memoria del dueño.

### 1.2 Alcance

Aplica a todos los proyectos de desarrollo web, aplicaciones Laravel, sitios institucionales, paneles administrativos, hosting administrado y mantenimiento. Cada proyecto puede tener excepciones, pero deben quedar escritas en un ADR y aprobadas.

### 1.3 Principios de trabajo

1. **Documentar primero, codificar después.** El prototipo, el backlog, el MER y el SOW son parte del producto.
2. **El cliente compra un resultado y un servicio**, no horas ni infraestructura. El precio se explica por el valor y el alcance, no por los insumos internos.
3. **Simplicidad antes que ingeniería innecesaria.** Lo que se pueda resolver con una solución clara y estándar, se hace así.
4. **Seguridad desde el diseño.** No se agrega al final; se valida en cada HU y en cada PR.
5. **Los datos, el dominio y el contenido son del cliente.** El proveedor los administra, no los secuestra.
6. **No se promete lo que no se controla** (ranking en Google, disponibilidad absoluta, 24/7, anti-phishing, cambios ilimitados, “sin deuda técnica”).
7. **Un solo lugar de verdad.** El repositorio y su documentación mandan sobre mensajes sueltos.
8. **Todo cambio de alcance se cotiza y se aprueba por escrito** antes de ejecutarse.
9. **Respaldos sin restauración probada no son respaldos.**
10. **No crecer más rápido que los procesos.** Primero el método, después el equipo; primero los clientes, después la infraestructura.

---

## 2. Roles, responsabilidades y accesos

### 2.1 Roles de la empresa

| Rol | Responsabilidad principal | Decide / aprueba |
|---|---|---|
| **Dueño / Product Owner** | Relación con el cliente, precio, SOW, prioridades, facturación | Alcance, precio, excepciones, cierre |
| **Líder técnico / Arquitecto** | Arquitectura, seguridad, repositorio, CI/CD, backups, integraciones | Decisiones técnicas y ADR |
| **Desarrollador/a** | Implementar HUs, tests, documentación, PR | Detalles de implementación dentro de la HU |
| **QA / Revisor/a** | Verificar criterios, regresiones, seguridad y accesibilidad | Aprobación de QA; no necesariamente el mismo que desarrolla |
| **Cliente** | Aportar contenido, datos, accesos, aprobaciones y pagos | Aceptación funcional y contenido |
| **Colaborador externo** | Tareas acotadas bajo este SOP | Nada sin autorización escrita |

Si una persona cumple varios roles, se mantienen igual los **controles**: checklist, PR, CI, revisión y evidencia. En proyectos críticos, buscar una revisión externa para seguridad o despliegue.

### 2.2 Roles del sistema

Los roles de negocio se definen en cada proyecto, pero el mínimo es:

- **Visitante:** solo lectura. Sin registro público salvo decisión expresa.
- **Administrador:** carga y edita contenido desde el panel, con auditoría. Por defecto, el cliente recibe **dos cuentas de administrador** para el proyecto.
- **Técnico:** desarrollador/mantenimiento. Acceso al servidor, backups, configuración y usuarios. **No** es un panel de contenido para el cliente.

Reglas:

- El cliente **no recibe root** por defecto. Si se negocia, queda escrito en el SOW y se define el límite de soporte.
- El cliente puede tener acceso al panel de administración sin acceso al sistema operativo.
- El acceso a `/logincampus` (o la ruta que se defina) es una capa extra, no una medida de seguridad suficiente.
- No se crean cuentas de visitantes ni registros públicos sin autorización y análisis de privacidad.
- Toda acción sensible queda auditada: quién, cuándo, qué.

### 2.3 Accesos y credenciales

- Usar **gestor de contraseñas**. Nunca contraseñas en el chat, en el repo o en un documento.
- Cuentas separadas por persona; prohibido compartir usuarios y contraseñas.
- **2FA** obligatorio en GitHub, correo, Proxmox y paneles críticos.
- **SSH solo con llaves**. Deshabilitar autenticación por contraseña y `PermitRootLogin` por contraseña.
- Aplicar **mínimo privilegio**. El desarrollador no necesita acceso de cliente a datos de otros clientes.
- Al sumar o retirar un colaborador, actualizar la lista de accesos y rotar secretos compartidos.
- No entregar acceso a producción para probar. Probar en staging.
- Si una contraseña se expone (chat, captura, ticket), **rotarla inmediatamente**.
- Los backups y credenciales de infraestructura se guardan en un lugar seguro, no en el repositorio del cliente.

---

## 3. Ciclo de vida: 9 fases y puertas

Usar la metodología del Playbook. La tabla resume las puertas y la evidencia que debe existir.

| Fase | Objetivo | Entregable principal | Puerta de salida | Evidencia |
|---:|---|---|---|---|
| 0 | Descubrimiento y captación | Brief de 1 página | Cliente, problema y usuarios validados | Brief + entrevista |
| 1 | Requerimientos | Backlog de HUs | HUs con criterios de aceptación, priorizadas | Backlog + ficha |
| 2 | Documentación | Checklist completo | **Documentación cerrada y SOW firmado** | Checklist firmado + SOW |
| 3 | Diseño | MER, diccionario, ADR, wireframes/prototipo | Diseño y prototipo aprobados | MER + ADR + prototipo |
| 4 | Planificación | Plan de sprints, riesgos, estimación | Estimación y DoD acordados | Plan + tablero |
| 5 | Desarrollo | Código + tests | PR revisado y CI verde | PR + tests + CI |
| 6 | QA | Matriz de pruebas, cobertura, UAT | Casos aprobados | Matriz + evidencia |
| 7 | Despliegue | Staging y producción | Deploy verificado y rollback probado | Checklist de deploy |
| 8 | Cierre y mantenimiento | Manuales, transferencia, retrospectiva | Cliente conforme | Acta + manuales |

**Reglas de transición:**

- No se pasa a la Fase 5 sin la Fase 2 cerrada y el **SOW firmado**. Si el cliente tiene urgencia por ver código antes, se explica el riesgo y se ofrece un plan con fechas; no se rompe la puerta en silencio.
- El prototipo se puede hacer antes de cerrar todo el resto; el cliente debe aprobarlo por escrito/URL.
- Las fases pueden solaparse solo si el dueño lo aprueba y se documenta. “Estamos haciendo un poquito de código mientras cerramos docs” no es una excepción válida.
- Cada puerta tiene evidencia en `docs/`. Si no está, la fase no está cerrada.
- El SOW puede firmarse con el prototipo aprobado como anexo, pero **no** con un alcance vago.

---

## 4. Inicio de proyecto: qué relevar

**Usar la plantilla [01-alta-proyecto.md](01-alta-proyecto.md).** Esta sección dice qué no puede faltar y para qué.

### 4.1 Datos mínimos según el momento

| Momento | Mínimo |
|---|---|
| Antes de cotizar | Cliente, problema, usuarios, alcance grueso, restricciones, presupuesto, plazo, decisor |
| Antes de firmar el SOW | Alcance detallado, exclusiones, contenido, legales, dominio, hosting, servicio, pago, mantenimiento, supuestos |
| Antes de escribir código | Checklist de Fase 2 completo, MER/diccionario, ADR, prototipo aprobado, repo, CI, staging, acceso, SOW firmado y anticipo |

**No cerrar precio final sin alcance formalizado.**

### 4.2 Lo que hay que relevar

#### A. Cliente, contrato y decisión

- Nombre legal, nombre comercial, marca y localidad.
- Persona de contacto; quién decide; quién firma; quién paga.
- Datos de facturación y condición fiscal.
- ¿Hay comisión, socios o varias personas que aprueban? ¿Cómo se aprueba?
- ¿Hay NDA? ¿Quién es dueño del contenido y del dominio?
- ¿Hay un sistema anterior, un proveedor actual o un compromiso vigente?

#### B. Problema, objetivo y éxito

- ¿Qué problema se resuelve? ¿Cómo se resuelve hoy?
- ¿Qué duele y cuánto cuesta (tiempo, dinero, oportunidad)?
- ¿Cómo se mide el éxito? Métricas y fecha de evaluación.
- ¿Qué se quiere lograr en 3, 6 y 12 meses?
- ¿Qué riesgo tiene el cliente si no se hace? ¿Qué pasa si se hace mal?
- ¿Hay un evento, torneo, campaña o fecha que condicione el lanzamiento?

#### C. Usuarios y roles

- ¿Quiénes usan el sistema? ¿Cuántos? ¿Son internos o público?
- ¿Cuántos administradores/operadores? ¿Quién carga contenido? ¿Quién da de baja?
- ¿El visitante tiene cuenta? ¿Debe registrarse? ¿Puede comentar, pagar o subir contenido?
- ¿Cuántos usuarios concurrentes o totales se esperan? (por ejemplo, “1.000 usuarios”: aclarar si son simultáneos, diarios o totales).
- ¿Quién paga el contenido y la capacitación?
- ¿Quién audita o revisa la carga?

#### D. Alcance y funcionalidad

- Mapa de historias: recorrido del visitante y del administrador.
- Funcionalidades Must / Should / Could / Won’t.
- Reglas de negocio: unicidad, cupos, estados, fechas, permisos, aprobaciones, vencimientos.
- Entradas y salidas; formularios; notificaciones; exportaciones.
- Flujos de error y estados vacíos.
- Integraciones: redes, YouTube, mapas, WhatsApp, email, pagos, CRM, ERP, API.
- ¿Qué **no** entra? Escribirlo explícitamente.
- ¿Qué es un prototipo y qué es un dato real?

#### E. Contenido y marca

- Nombre, logo, escudo, imagen de fondo, colores exactos, tipografía.
- Archivos **vectoriales** (SVG/AI/PDF) y versiones para web.
- Fotos y videos: quién los saca, quién los autoriza, quién los edita, derechos de uso.
- Textos, biografía, historia, CV, teléfonos, direcciones, horarios, redes.
- ¿Hay autorización para publicar imágenes y nombres de **menores**?
- ¿Se publican nombres completos, iniciales o solo estadísticas?
- ¿Quién carga y cada cuánto? ¿El cliente o el desarrollador?
- ¿Qué pasa si el cliente no entrega contenido? (riesgo y fecha).

#### F. Requisitos no funcionales

- **Capacidad:** 1.000 usuarios (u otro número): concurrentes o totales; picos; tiempo de respuesta.
- Disponibilidad esperada; SLA; ventanas de mantenimiento.
- Seguridad: roles, 2FA, auditoría, backups, datos sensibles, protección de menores.
- Privacidad: qué datos se guardan, finalidad, consentimiento, retención, quién es responsable.
- Accesibilidad: WCAG 2.1 AA como objetivo; teclado, foco, contraste, alt.
- Compatibilidad: navegadores actuales; móvil; Brave; tamaños.
- SEO: dominio propio, títulos, datos estructurados, sitemap; **no** ranking garantizado.
- Idioma, zona horaria (Argentina), moneda, formatos.
- Integraciones y dependencias de terceros.
- Analítica y reportes.

#### G. Legales y privacidad

- Política de privacidad, términos de uso, política de cookies.
- Consentimiento de imagen y datos de menores; padre/tutor responsable.
- Responsable del tratamiento de datos.
- Retención y eliminación de datos.
- Confidencialidad/NDA.
- Propiedad intelectual: contenido, código, licencia.
- Formularios: análisis de spam, datos personales, consentimiento, autorización.

#### H. Infraestructura, dominio y correo

- Dominio: titularidad, registrador, vencimiento, DNS.
- Hosting: actual, si existe; VM/VPS/dedicado; sistema operativo; PHP; base de datos; proveedor.
- Correo: proveedor, cuentas, planes, MX, SPF/DKIM/DMARC; ¿se incluye?
- SSL y Cloudflare.
- Repositorio GitHub; acceso; ramas; CI/CD.
- Backups: actuales, frecuencia, destino, restauración.
- Monitoreo y alertas.
- SSH/administración; quién tiene acceso; MFA.
- Capacidad y escalabilidad; necesidad de IPs adicionales.
- Staging y producción; migración.

#### I. Comercial y de proyecto

- Presupuesto y rango.
- Plazo de desarrollo y fecha de inicio.
- Forma de pago (por ejemplo 40/30/30) y anticipo.
- Precio de mantenimiento, hosting, dominio, correo y modificaciones.
- Garantía (por ejemplo 60 días), soporte, SLA.
- Forma de facturación e impuestos.
- Cronograma y reuniones de aprobación.
- Canal de comunicación y responsable del cliente.
- Cómo se aprueba un cambio y quién lo paga.

#### J. Activos y accesos iniciales

- Logo, escudo, fondos, fotos, textos, CV, catálogos.
- Dominio, DNS, correo, redes, YouTube.
- Repositorio, servidor, panel del proveedor, base de datos actual.
- API keys; **no** enviar secretos por chat; usar gestor y rotar.
- Acceso a Google Search Console, Analytics, redes, hosting.

### 4.3 Reglas del alta

- Si un dato no existe, se marca “a definir” con responsable y fecha. **No se inventa**.
- Los datos personales reales no se usan en prototipos ni staging sin necesidad.
- Una web no se publica con contenido inventado como si fuera real. El prototipo puede usar placeholders, pero el sitio final requiere contenido real.
- Si el cliente no entrega autorizaciones de menores, no se publican nombres ni imágenes.
- Si no hay SOW, no hay código.
- Si el cliente no puede pagar el alcance, se recorta alcance; no se baja la calidad ni se regala trabajo.

---

## 5. Comercial, SOW y servicios

### 5.1 Forma de cotizar

Separar siempre estos conceptos en la propuesta:

1. **Desarrollo** (pago único).
2. **Mantenimiento** (mensual, si se contrata).
3. **Alojamiento administrado** (VM, backups, monitoreo, actualizaciones; precio mensual).
4. **Configuración de dominio, DNS y SSL** (pago único o incluido, según se acuerde).
5. **Correo** (opcional; casillas y administración; costo aparte).
6. **Modificaciones y desarrollos nuevos** (por hora o presupuesto).
7. **Contenido**: la carga la hace el cliente; si la hace el proveedor, se cobra aparte.

No mezclar “hosting” con “mantenimiento” sin decir qué incluye cada uno. No mezclar el costo de la infraestructura con el precio del servicio.

### 5.2 Costos internos, precio y hosting reseller

- El costo del servidor dedicado, del Proxmox, del hardware y de los proveedores es **costo interno**. No se detalla en el SOW ni en la propuesta al cliente.
- El cliente compra un **servicio** (por ejemplo “Alojamiento administrado — ARS X/mes”), no el hardware.
- **No mentir**: si la VM está en un Proxmox compartido, se ofrece como **VM administrada**, no como servidor físico exclusivo. Si el cliente necesita hardware dedicado, se cotiza aparte.
- Tener una **planilla interna** con: costo del dedicado, setup, backups, dominios, correo, soporte, impuestos, cantidad de VMs, punto de equilibrio y margen.
- No comprar un dedicado para **un solo** cliente. Con un costo de referencia de dedicado y 100.000 por VM: con 1 se pierde; con 2 apenas se cubre el servidor, sin backups, soporte ni impuestos; con 3–4 empieza a tener sentido; ideal 4–5. La decisión final se toma con números reales.
- No usar el abono de un cliente para financiar, sin contabilidad, la infraestructura de otros clientes. Asignar costos por proyecto.
- Ejemplo vigente (2026-12): alojamiento 100.000/mes por VM; configuración de dominio 50.000–100.000 (pago único); desarrollo aparte; modificaciones aparte; correo aparte; mantenimiento a definir. Es un ejemplo interno, no una tarifa inmutable.
- El dominio se registra **a nombre del cliente**. El proveedor puede administrarlo, pero no adueñarse.
- Si el cliente pide root, cambia el contrato: se define qué soporte incluye, qué no, y quién se hace responsable de la configuración del sistema operativo. Por defecto, el cliente recibe **dos cuentas de administrador** del panel, no root.

### 5.3 Condiciones recomendadas

- **Anticipo** 40% al firmar; 30% al aprobar staging; 30% al lanzar.
- **Mantenimiento** mensual adelantado; empieza al lanzar o al iniciar el hosting.
- **SOW firmado y primer pago** antes de empezar. No se trabaja “a ver si sale”.
- **Garantía** de 60 días por bugs del alcance.
- **Cambios** cotizados por escrito, mínimo 1 hora; urgencias +50% si se acuerda.
- **Aumento** trimestral por inflación/dólar, según se pacte.
- **Cancelación** con aviso de 30 días; se cobra lo trabajado.
- **Propiedad**: contenido y dominio del cliente; código licenciado o transferido al finalizar el pago, según SOW.
- **Facturación**: aclarar IVA, comprobante y condición fiscal.
- **No 24/7**, no cambios ilimitados, no contenido incluido, no SLA de proveedor que no se pueda cumplir.
- **No prometer**: primer puesto en Google, anti-phishing, híbrido activo-activo, disponibilidad absoluta, “sin deuda técnica” como garantía, ni concurrencia de usuarios sin prueba de carga.
- **No cargar contenido** salvo que se cobre y se defina.

### 5.4 SOW y contrato

Usar [04-SOW.md](04-SOW.md). El SOW debe incluir:

- Partes, antecedentes y problema.
- Solución, alcance, entregables y cronograma.
- Exclusiones y supuestos.
- Aceptación, garantía, cambios.
- Precio, forma de pago y mantenimiento.
- Hosting, dominio, correo y responsabilidades.
- Contenido y accesos que entrega el cliente.
- Privacidad, datos, propiedad intelectual, confidencialidad.
- SLA, soporte, cancelación.
- Anexos: prototipo, backlog, checklist de documentación.

**El SOW no incluye los costos internos del servidor ni la ganancia.** Esa información queda en la planilla interna.

### 5.5 Control de cambios

- Todo pedido que no esté en el SOW se registra como **solicitud de cambio**.
- Se estima, se cotiza por escrito y se aprueba antes de hacerlo.
- Si afecta plazo, se actualiza cronograma.
- No se implementa “porque es chiquito” sin dejar registro. Si el dueño decide regalarlo, queda documentado como cortesía y no crea precedente.
- Un cambio aprobado puede convertirse en una nueva HU o en una modificación de una HU existente.

---

## 6. Prototipo, UX y marca

El prototipo es una herramienta de decisión, no un entregable de producción.

### 6.1 Reglas del prototipo

- Es **estático** y sin backend. No se conecta a la base de datos ni a Laravel.
- Usa datos de ejemplo claramente marcados. **No** usa datos personales reales.
- Se versiona (`v0.1`, `v0.2`, …) y no se sobrescribe la versión aprobada.
- Se publica en una URL de staging/prototipo, con `noindex` y `Cache-Control: no-store`.
- El cliente aprueba una versión por escrito (mensaje, acta o correo). Esa versión es la línea base.
- Cualquier pantalla o funcionalidad que no esté en el prototipo aprobado es alcance nuevo.
- Al aprobarse, se guarda una captura de cada pantalla principal y se documenta la versión.

### 6.2 Reglas visuales

- Branding del cliente: logos vectoriales; colores; tipografía; imagen de fondo.
- Si falta un asset, usar un placeholder visible, no inventar marca.
- Responsive real entre 360 y 1920 px; probar 360, 768, 1024, 1280, 1440.
- Navegadores: últimas 2 versiones de Chrome, Edge, Firefox y Safari; probar **Brave** también.
- **No nombrar clases o IDs con `ad-*`, `ad`, `sponsors`, `ads`**: Brave Shields y listas de bloqueo pueden ocultarlos. Usar `lateral-*`, `publicidades`, etc.
- **No usar `aspect-ratio` como única fuente de altura** de imágenes. Definir alturas o usar imágenes con dimensiones; probar en Brave/Chrome.
- Imágenes con `width`/`height` o dimensiones declaradas; uso de `loading="lazy"` donde corresponda.
- No usar `source maps` en producción. Minificar JS/CSS.
- Accesibilidad: contraste, alt, foco visible, navegación por teclado, `prefers-reduced-motion`.
- No bloquear F12, clic derecho ni ofuscar: no es seguridad.
- Los formularios públicos no se incluyen por defecto. Si se pide uno, requiere autorización, antispam, privacidad y una HU propia.
- No usar videos locales pesados; preferir YouTube/Instagram/Facebook y guardar solo enlaces/embeds.

### 6.3 Aprobación

Registrar en `docs/`: versión, fecha, aprobador, captura, enlace, cambios pedidos y decisión. Si el cliente cambia el concepto, se actualiza el brief y el backlog; no se “arregla” en producción.

---

## 7. Requerimientos, HUs y control de alcance

### 7.1 Qué es una HU y cómo se registra

Una HU es una **mini-especificación** que debe permitir que una persona que no participó del descubrimiento entienda qué se necesita, para qué, cómo se acepta y qué no incluye.

**Estándar:**

- Formato de historia: “Como [rol], quiero [acción], para [beneficio]”.
- Criterios de aceptación verificables (Given/When/Then o checklist).
- Contexto y reglas de negocio.
- Referencias a prototipo, MER, ADR, issue, datos y pruebas.
- Estado, prioridad, release, estimación, responsable, dependencias.
- Historial de cambios.

**Registro de archivos:**

- **Estándar para proyectos nuevos:** una HU por archivo en `docs/hus/HU-<PREFIJO><NN>.md`, con un índice `docs/hus/README.md`.
- **Excelente opción para proyectos chicos:** un único `docs/backlog.md` con secciones por HU, siempre con los mismos campos. No mezclar formatos.
- El ID debe ser estable y único. No renumerar HUs aprobadas.
- El estado operativo puede vivir en GitHub Projects/Issues, pero la **especificación** vive en el archivo y se enlaza.
- Un PR debe referenciar el ID de la HU. Una HU cerrada debe tener evidencia (PR, staging, tests, capturas).

**Campos mínimos del archivo:** ver [02-HU.md](02-HU.md).

### 7.2 Estados

| Estado | Significado |
|---|---|
| **Borrador** | Se está escribiendo; no se implementa |
| **Ready** | Cumple Definition of Ready; se puede tomar |
| **En progreso** | Asignada y en desarrollo |
| **Bloqueada** | Hay una dependencia o decisión pendiente; indicar cuál |
| **En revisión** | PR abierto y en code review |
| **QA** | En pruebas funcionales/técnicas |
| **Done** | Criterios, tests, deploy a staging y evidencia completos |
| **Diferida** | Fuera de la release actual; queda registrada |
| **Cancelada** | Ya no se hace; dejar motivo y fecha |

No se pasa a **Done** si falta un criterio de aceptación o una prueba. No se “cierra” una HU con un commit local; se cierra con evidencia.

### 7.3 Criterios de aceptación

Cada HU debe cubrir, como mínimo:

- Flujo feliz.
- Validaciones y datos inválidos.
- Permisos y autorización por rol.
- Errores, estados vacíos y carga.
- Responsive y accesibilidad cuando aplique.
- Datos personales y consentimiento cuando aplique.
- Auditoría cuando el rol/cliente lo requiera.
- Seguridad: XSS, SQL, CSRF, archivos, rate limit.
- Pruebas: qué test verifica cada criterio.

Usar “Dado que / cuando / entonces” cuando ayude; usar checklist para lo no funcional. Evitar “debería funcionar bien”, “rápido”, “seguro”, “como sea”.

**Ejemplo:**

```gherkin
Dado que un visitante entra a /actividades
Cuando hay al menos una actividad activa
Entonces ve hasta 4 burbujas activas y el enlace a la página de Actividades
```

### 7.4 Definition of Ready (DoR)

Una HU está lista para desarrollo cuando:

- [ ] Tiene rol, objetivo y beneficio claros.
- [ ] Tiene criterios de aceptación verificables.
- [ ] Tiene alcance y exclusiones.
- [ ] Tiene referencias de diseño/prototipo.
- [ ] Tiene reglas de negocio y datos definidos.
- [ ] Tiene permisos y roles definidos.
- [ ] Tiene dependencias y riesgos identificados.
- [ ] Tiene estimación acordada.
- [ ] Tiene pruebas pensadas.
- [ ] El Product Owner y el líder técnico la revisaron.
- [ ] No hay una decisión bloqueante sin dueño/fecha.

### 7.5 Definition of Done (DoD)

Una HU está terminada cuando:

- [ ] Todos los criterios de aceptación se cumplen.
- [ ] Hay tests automáticos y el CI está verde.
- [ ] El código pasó por revisión.
- [ ] No hay secretos, depuración ni código muerto.
- [ ] Se validaron permisos, secciones y errores.
- [ ] Se revisó accesibilidad y responsive cuando aplique.
- [ ] Se revisaron los puntos de seguridad de la sección 9.
- [ ] Se actualizaron docs, MER, ADR, README y esta HU.
- [ ] Se desplegó y verificó en staging.
- [ ] QA y UAT están aprobados.
- [ ] Hay plan de rollback y migraciones reversibles/backup.
- [ ] El tablero y el historial de la HU quedaron actualizados.

En HUs de documentación o infraestructura, el DoD puede variar, pero debe quedar escrito.

### 7.6 Trazabilidad

Mantener la cadena:

`prototipo → HU → MER/diccionario → ADR → PR → tests → deploy → evidencia`

- Cada PR menciona la HU.
- Cada cambio de arquitectura se documenta en un ADR.
- Cada tabla/campo nuevo se actualiza en el MER/diccionario.
- Cada decisión de alcance se registra en la HU o en el SOW.
- Cada bug que llegue a producción debe originar una HU, un test y una entrada en el postmortem si fue grave.

### 7.7 Control de cambios de alcance

- No se cambia una HU aprobada en silencio.
- Si el cliente pide algo nuevo, se crea una HU o una solicitud de cambio y se cotiza.
- Si un desarrollador descubre que la HU requiere más trabajo, se comunica antes de implementar; se reestima y se decide.
- Las decisiones del cliente se registran con fecha. No se depende de conversaciones informales.

### 7.8 Planificación, sprints y seguimiento

- Mantener el backlog priorizado y con al menos una o dos iteraciones de HUs en estado **Ready**.
- Sprints de 1–2 semanas; al inicio, elegir HUs según capacidad real, dependencias y riesgos.
- Definir objetivo del sprint, WIP máximo y responsables; no sobrecargar.
- Reunión diaria breve (15 min) si hay equipo: qué hice, qué sigue, qué bloquea.
- Revisión con el cliente (semanal o por hito): mostrar avances en staging y registrar decisiones.
- Retrospectiva: qué funcionó, qué mejorar, qué acción concreta se toma.
- El tablero debe reflejar el estado real; no usar el estado como adorno.
- Ningún cambio de alcance entra a mitad del sprint sin aprobación del Product Owner; se registra como nueva HU o cambio del SOW.
- Estimar con tallas/horas; comparar estimado vs. real para mejorar.
- Reporte de estado semanal: hecho, próximo, riesgos, decisiones pendientes.
- En modo solo: hacer igual un plan semanal y una revisión de cierre; usar checklist para no saltear pasos.

---

## 8. Estándares de código y arquitectura

### 8.1 Stack de referencia

- **Backend:** Laravel 13 (o versión vigente acordada en ADR), PHP 8.5 en producción, `composer.json` con `^8.3` o superior según el proyecto.
- **Base de datos:** PostgreSQL 16+ (estándar de la empresa); SQLite para desarrollo/pruebas rápidas; CI con SQLite y PostgreSQL. MySQL/MariaDB solo si el cliente lo exige y se documenta en un ADR.
- **Frontend:** Blade + Tailwind CSS 4 + Vite; JS mínimo necesario.
- **Servidor:** Nginx, PHP-FPM, HTTPS.
- **Tests:** Pest como estándar de la empresa. El proyecto actual está con PHPUnit 12; si se migra, se hace con una HU y se documenta. No mezclar dos frameworks en el mismo proyecto sin decisión.
- **Infraestructura:** VM por proyecto; staging separado de producción; NPM para HTTP/HTTPS; Cloudflare para WAF/DDoS.
- **Correo:** proveedor externo o servidor central; **NPM no maneja correo**.
- **Versiones:** quedan fijadas en el README y en CI. Cambiarlas requiere ADR.

### 8.2 Arquitectura

- MVC + **Service Layer / Actions** para lógica de negocio.
- Controladores finos: validar, autorizar, orquestar y devolver respuesta.
- **Form Requests** para validación; **Policies** para autorización; **Events/Jobs** para tareas pesadas; no lógica en Blade.
- Uso de Eloquent con relaciones; evitar consultas N+1.
- No usar `env()` fuera de `config/`; usar `config()`.
- Configuración en `.env`; `.env.example` documentado; secretos nunca versionados.
- Nombres claros; evitar abreviaturas crípticas; un concepto por clase.
- Manejar errores y excepciones; no silenciar fallos.
- Código de dominio y documentación en español; APIs/patrones del framework en inglés. No mezclar idiomas dentro de una misma capa. Si se decide inglés, se documenta en ADR y se es consistente.
- Sin código muerto, sin comentarios obvios; comentar el “por qué” cuando no sea evidente.
- Los cambios grandes se dividen en HUs; no mezclar refactors masivos con funcionalidades sin aprobación.

### 8.3 Base de datos

- Migraciones, seeders y factories versionados.
- Claves foráneas, índices justificados, restricciones de unicidad.
- Soft deletes cuando el negocio necesita historial; baja lógica según la HU.
- Transacciones para operaciones críticas; `lockForUpdate` cuando haya concurrencia real.
- Normalización justificada (1FN–4FN) y diccionario de datos.
- No hacer cambios destructivos sin backup, plan de migración y rollback.
- No guardar archivos binarios pesados en la base; no guardar videos propios si se usan enlaces externos.
- Fechas en UTC en la base; mostrar en zona horaria de Argentina.
- No usar SQL crudo con entrada de usuario.

### 8.4 UI/UX

- Blade + Tailwind; componentes reutilizables; estilos consistentes.
- No lógica de negocio en vistas.
- Formularios con labels, validación visible, estados de error y foco.
- Imágenes optimizadas; alt; dimensiones; lazy loading.
- Responsive 360–1920; menú móvil accesible; foco visible.
- No `ad-*`; no depender de `aspect-ratio` como única altura.
- No mostrar datos internos, costos, credenciales ni información de otros clientes.
- Los textos de interfaz en español; mensajes claros; no “Error 500”.
- No bloquear F12; no ofuscar.
- Los formularios públicos requieren análisis de spam, privacidad y consentimiento.
- El panel debe ser usable por personas no técnicas; acciones destructivas con confirmación.

### 8.5 Rendimiento y capacidad

- Definir “1.000 usuarios”: concurrentes o totales. Si son concurrentes, requiere prueba de carga y estrategia de caché/CDN.
- Paginación (por ejemplo, 12 elementos) en listados grandes.
- Evitar N+1; indexar; cachear lo que corresponda; medir antes de optimizar.
- Medios pesados fuera del servidor (Instagram/Facebook/YouTube) y embeds con fallback.
- Backups y almacenamiento dimensionados; no llenar el disco con videos.
- Presupuesto de respuesta y disponibilidad definidos en el SOW/SLA.
- Monitoreo de errores, tiempos, disco, memoria y base de datos.
- Las imágenes se optimizan (WebP/AVIF cuando sea posible) y se re-encoden al subir.

### 8.6 Uso de asistentes de IA

- Se permite usar IA para redactar, revisar o generar código, pero **la responsabilidad es humana**.
- No pegar secretos, credenciales, datos personales de clientes ni información confidencial en prompts de herramientas externas.
- Leer y aplicar las instrucciones del repo (`AGENTS.md`, si existe).
- Todo código generado pasa por revisión, tests y CI; no se mergea automáticamente.
- Documentar si una decisión relevante fue asistida por IA y validarla técnicamente.
- La IA no reemplaza la comprensión del proyecto ni el criterio de seguridad.

---

## 9. Seguridad (política obligatoria)

### 9.1 Principio

El código HTML, CSS y JS del cliente es **público**: el navegador lo recibe. La seguridad no se logra ocultando código, sino validando y autorizando en el servidor.

No usar `security by obscurity` como única defensa: una ruta `/logincampus` sin enlaces ayuda a reducir ruido, pero **no** es una barrera suficiente. La protección real es 2FA + contraseñas fuertes + rate limit + bloqueo + auditoría + WAF/Cloudflare + infraestructura actualizada.

### 9.2 Inyección SQL

- Usar **Eloquent / Query Builder con bindings**. No concatenar input de usuario en SQL.
- Evitar `DB::raw` con variables no confiables; si es imprescindible, usar bindings y justificarlo.
- No exponer errores SQL ni stack traces al usuario.
- Usuario de base de datos con privilegios mínimos; no usar root para la aplicación.
- Validar y normalizar entradas; no confiar en el cliente.
- Tests automáticos con payloads de inyección; revisiones de código específicas.
- En formularios y APIs, validar tipo, longitud, formato y reglas de negocio.
- Si se usa un ORM o query builder, no asumir que todo es seguro: revisar consultas dinámicas, `orderBy` con input, filtros y búsquedas.

### 9.3 Autenticación, sesiones y permisos

- Contraseñas con hash (bcrypt/argon2); nunca en texto plano.
- Contraseñas fuertes; 2FA/TOTP para administradores y técnicos.
- Rate limit y bloqueo temporal tras intentos fallidos.
- Sesiones seguras; cookies `Secure`, `HttpOnly`, `SameSite`; HTTPS.
- Cierre de sesión; expiración; reautenticación para acciones críticas.
- Roles y permisos con `Policies`/`Gates`; denegar por defecto.
- Autorización **en el servidor**; no ocultar botones como única protección.
- Evitar **IDOR**: no confiar en IDs de la URL; autorizar el recurso con Policy y tests por rol.
- APIs y webhooks: autenticación, firma/verificación, idempotencia, rate limit y claves fuera del front.
- Registro de accesos y acciones (auditoría).
- No hay registro público de usuarios salvo decisión expresa y análisis de privacidad.
- No compartir cuentas; cada persona con su cuenta.
- Reset de contraseña seguro; si no hay email, lo hace el técnico.
- Ruta de login no enlazada, no indexada; no es seguridad por sí sola.

### 9.4 Validación, XSS y CSRF

- Validar todo en servidor con Form Requests/reglas.
- Escapar salida por defecto en Blade (`{{ }}`); usar `{!! !!}` solo con HTML sanitizado y confiable.
- CSP, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, HSTS.
- CSRF en formularios y estado; no deshabilitar sin decisión.
- No confiar en parámetros de URL, hidden inputs, ni datos del front.
- Sanitizar HTML enriquecido si el cliente puede cargarlo; evitar WYSIWYG sin filtro.
- Validar redirecciones y URLs de retorno.
- Rate limiting en endpoints públicos.

### 9.5 Archivos y contenido

- Validar MIME real, extensión, tamaño y dimensiones; no confiar en el MIME del cliente.
- Re-encodear imágenes; renombrar con nombre aleatorio; no ejecutar desde carpeta pública si no corresponde.
- Prohibir o sanitizar SVG; no permitir ejecución de scripts.
- Límites de subida por tipo; no permitir videos locales si se usan embeds externos.
- Guardar PDF/CV en ubicación controlada; validar que sean PDF reales.
- Controlar acceso a archivos privados.
- No mostrar rutas internas ni errores de almacenamiento.
- Auditoría de quién subió/reemplazó.
- El contenido de terceros (embeds) puede desaparecer; mostrar fallback y enlace.

### 9.6 Secretos, configuración y despliegue

- Secretos en `.env` o gestor de secretos; nunca en el front, repo, capturas, chats o tickets.
- `.env` fuera del repo; `.env.example` con nombres pero sin valores.
- Variables de entorno por ambiente; no reutilizar credenciales de producción en staging.
- Minificar JS/CSS en producción; no generar source maps.
- `APP_ENV=production`, `APP_DEBUG=false`; no mostrar detalles de error.
- HTTPS obligatorio; HSTS.
- Logs fuera del directorio público; no incluir datos sensibles.
- Rotar claves al retirar colaboradores o ante sospecha.
- Backups cifrados y con acceso restringido.
- Revisar permisos de archivos y directorios.

### 9.7 Fuerza bruta, abuso, spam y DDoS

- 2FA obligatorio para administradores y técnicos.
- Rate limit por IP/usuario; bloqueo temporal; captcha/honeypot en formularios públicos.
- WAF/Cloudflare delante; reglas de rate limit; no exponer el origen.
- `fail2ban` o CrowdSec en servidores propios; SSH con llaves; firewall.
- No abrir la interfaz de administración del servidor (8006, paneles) a Internet sin VPN/allowlist/2FA.
- No confiar en la URL secreta como control.
- Plan de respuesta ante DDoS: Cloudflare, soporte del proveedor, página de estado, comunicación.
- Monitoreo de tráfico y errores.

### 9.8 Dependencias, logs y errores

- Ejecutar `composer audit` y `npm audit` en CI.
- Revisar y actualizar dependencias; no dejar paquetes abandonados.
- No exponer stack traces, rutas, versiones exactas ni configuración.
- Logs rotados; no contener contraseñas, tokens ni datos de menores.
- Errores manejados; no silenciar.
- Revisar advisories y CVEs de Laravel/PHP.

### 9.9 Privacidad, menores y formularios

- Minimizar datos: pedir solo lo necesario.
- Consentimiento explícito; política de privacidad y términos.
- Autorización de padres/tutores para imágenes y datos de menores.
- Definir y documentar retención y eliminación.
- No usar datos reales en prototipos/staging.
- Formularios públicos: solo con aprobación del cliente, análisis de riesgo, antispam, rate limit y responsable de datos.
- Pagos: usar pasarela PCI; no almacenar tarjetas/CVV; verificar webhooks; no exponer claves en el front.
- Inscripción a club/campus: presencial por defecto; si hay formulario, no publicar hasta definir consentimiento, campos y acceso.
- Exportaciones CSV con datos personales: acceso restringido, cifrado si aplica y auditoría.
- No vender datos ni usarlos para fines no autorizados.

### 9.10 Infraestructura y accesos

- SSH solo con llaves; deshabilitar password/root; 2FA en Proxmox.
- Firewall; solo puertos necesarios; WebGUI 8006 solo LAN/VPN.
- Usuarios separados; no cuentas compartidas.
- Actualizaciones del sistema operativo, PHP, Laravel y dependencias.
- Monitoreo de SMART, disco, memoria, CPU, servicios, SSL y backups.
- Backups fuera del servidor y restauración probada.
- No guardar credenciales de clientes en el repo.
- No usar la cuenta del cliente para pruebas.

### 9.11 Checklist de seguridad para PR

- [ ] No hay secretos ni datos personales en el código, front, docs o tests.
- [ ] La autorización se valida en el servidor (no solo ocultar UI).
- [ ] No hay SQL inseguro; bindings/ORM; no errores SQL expuestos.
- [ ] Validación de entradas y salida escapada (XSS/CSRF).
- [ ] Se validan y limitan archivos; re-encode si corresponde.
- [ ] Rate limit en login/formularios.
- [ ] Errores no exponen datos internos.
- [ ] Logs y auditoría correctos.
- [ ] Assets minificados sin source maps; `.env` fuera del repo.
- [ ] Dependencias auditadas.

---

## 10. Testing y QA

- **Estándar:** Pest (o PHPUnit si se documenta como excepción). Feature y unit tests; tests de autorización, validación, archivos, seguridad y reglas de negocio.
- **Cobertura:** objetivo 85%; mínimo 80% para código nuevo; 90% en módulos críticos (auth, permisos, pagos, datos de menores).
- **Bases:** SQLite para tests rápidos y PostgreSQL en CI; no usar SQL específico de una base sin justificación.
- **Fixtures:** factories y seeders; datos anonimizados; nunca datos reales.
- **Frontend:** pruebas manuales y, si el proyecto lo justifica, E2E (Dusk/Playwright) en flujos críticos. No es obligatorio E2E en todos los proyectos.
- **Seguridad:** tests con payloads de SQLi/XSS/IDOR; pruebas de acceso por rol; validación de archivos; rate limit.
- **Capacidad:** si el requisito es “1.000 usuarios concurrentes”, hacer prueba de carga (k6/Artillery/JMeter) y documentar condiciones, resultado y cuellos de botella. Si son totales, dimensionar.
- **Navegadores:** Chrome, Edge, Firefox, Safari y Brave; móviles reales cuando se pueda.
- **Accesibilidad:** teclado, foco, contraste, labels, alt, lectores.
- **Matriz de pruebas:** ID, precondición, pasos, resultado esperado, obtenido, estado, evidencia.
- **QA:** revisar los tres perfiles (visitante, administrador, técnico); estados vacíos; errores; permisos; contenido largo; sin conexión.
- **Regresión:** suite completa antes de release.
- **UAT:** el cliente valida en staging antes de producción. Registrar aprobación.
- **No se mergea** código sin tests y CI verde, salvo excepción documentada.

---

## 11. Git, ramas, commits y PRs

- Repositorio **privado** en GitHub. `main` protegida; no push directo.
- **GitFlow** acordado: `main` (producción), `develop` (integración/staging), ramas `feat/`, `fix/`, `hotfix/`, `docs/`, `chore/`, `refactor/`; releases con tag.
- Rama por HU; nombre con ID: `feat/HU-C01-home-campus`.
- Ramas de hotfix salen de `main` y vuelven a `main` y `develop`.
- Commits convencionales: `feat(HU-C01): ...`, `fix(auth): ...`, `docs: ...`.
- Un PR chico (≤ 400 líneas) es más fácil de revisar; separar refactors.
- PR incluye: qué cambia, por qué, cómo probarlo, HU, capturas, migraciones, pruebas, deploy/rollback y checklist.
- Code review obligatorio cuando hay más de una persona. Si es solo el dueño, usar CI + revisión externa en cambios críticos.
- Revisar: funcionalidad, tests, errores, estilo, seguridad, impacto en otros módulos.
- No se hace merge con CI rojo, conflictos sin resolver, secretos o archivos de entorno.
- No se reescribe historia compartida ni se hace force-push a `main`/`develop`.
- Después del merge: borrar rama, actualizar HU, documentación y changelog.
- Versión de release semántica o fecha, acordada; tag y changelog.
- No commitear `.env`, `storage/logs`, backups, credenciales, archivos de clientes sin autorización.

Usar [07-PR.md](07-PR.md).

---

## 12. CI/CD y entornos

### 12.1 CI (integración continua)

Cada PR y push a `develop` debe ejecutar:

1. Instalar PHP y extensiones.
2. `composer install` (sin dev en producción, con dev en tests).
3. Copiar `.env.example`, generar `APP_KEY`, configurar DB.
4. `php artisan migrate` en DB de prueba.
5. Tests (SQLite y PostgreSQL).
6. `php artisan test` / Pest.
7. Pint (`pint --test`).
8. `composer audit`.
9. Build de assets (`npm ci && npm run build`).
10. Opcional: análisis estático/seguridad.

- Matriz de PHP: 8.4 y 8.5 cuando aplique; la versión de producción se fija en ADR.
- Secrets en GitHub Actions; no imprimir en logs.
- CI falla en rojo; no se ignora.
- Cache de dependencias para velocidad.
- PHP/Node/DB versionados.

### 12.2 CD y entornos

- **Staging** separado de producción. Misma configuración, datos de prueba.
- Deploy a staging desde `develop` (automático o manual aprobado).
- Producción solo desde un tag/release aprobado, con backup previo.
- Flujo de deploy documentado: backup, `composer install --no-dev`, migraciones, build, caché, colas, verificación.
- Estrategia de rollback: tag anterior/artefacto + backup de DB; probada.
- No ejecutar migraciones destructivas sin backup y plan.
- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, secure cookies, logs fuera de público.
- No source maps; assets minificados.
- Usuario de deploy con permisos mínimos; no root; SSH por llave.
- Staging en Proxmox casero (estado actual); producción (VM/dedicado) se define más adelante.
- No comprar/contratar producción hasta tener alcance, SOW, clientes y backups.
- Monitoreo post-deploy: logs, disponibilidad, errores, SSL.

---

## 13. Infraestructura, backups, dominios y correo

### 13.1 Estándar de infraestructura

- VM por cliente; separar producción y staging.
- Proxmox para VMs; NPM (Nginx Proxy Manager) para HTTP/HTTPS y certificados; Cloudflare para WAF/DDoS.
- Un servidor físico dedicado puede alojar varias VM; el costo interno no se muestra en el SOW.
- Para clientes con requisitos de disponibilidad, usar datacenter (VPS/dedicado), no el Proxmox doméstico.
- El Proxmox casero se usa para staging/CI/CD/backup/laboratorio.
- No comprar un dedicado por un solo cliente; mínimo 3 VMs para cubrir costos y tener margen, ideal 4–5.
- No usar hosting compartido para proyectos que necesiten root, fail2ban/CrowdSec, backups propios, CI/CD o control total. Para sitios simples sin esos requisitos puede evaluarse, pero el estándar Laravel de la empresa va en VM/VPS/dedicado.
- **Dimensionamiento mínimo para Laravel + PostgreSQL + Nginx:** 2 vCPU, 2 GB RAM y 20 GB NVMe (4 GB de RAM si hay más tráfico o caché). Un plan de 1 vCPU / 1 GB / 10 GB es de laboratorio, no de producción; una excepción debe quedar en ADR con mitigación y plan de upgrade. Si el requisito es “1.000 usuarios concurrentes”, medir con prueba de carga y probablemente subir a 4 vCPU / 8 GB o más.
- No prometer servidor dedicado exclusivo si es una VM en infraestructura compartida.
- Un solo IPv4 puede atender varios dominios web vía NPM. Para correo, usar un servidor central o proveedor externo; **no** un servidor de correo por VM con una sola IP.
- Cloudflare: DNS, proxy web, WAF, rate limit; los registros MX no se proxean.
- Documentar hosts, VMs, IPs, dominios, responsables y capacidades.

### 13.2 Backups y restauración

- **3-2-1**: 3 copias, 2 medios, 1 fuera del sitio.
- Backup de base de datos y de archivos/imágenes/CV; no solo de la VM.
- Frecuencia definida (por ejemplo diaria); retención (por ejemplo `keep-daily=7`, `keep-weekly=4`, `keep-monthly=2`).
- No guardar el único backup en el mismo disco/host. Tener copia offsite y probar restauración periódicamente.
- Un backup semanal del proveedor no reemplaza el backup diario/offsite ni la prueba de restore. Verificar frecuencia, retención y restauración.
- Monitorear capacidad del disco de backup; el llenado silencioso es una falla.
- Restaurar una VM/BD/archivo de prueba al menos cada 60 días; registrar fecha, resultado y responsable.
- Backups cifrados si contienen datos personales.
- Probar rollback de migraciones y deploy.
- No usar “backup” como sinónimo de “snapshot” sin entender la diferencia.

### 13.3 Dominio, DNS y SSL

- Dominio a nombre del cliente. El proveedor puede administrar DNS pero no adueñarse.
- Registrar vencimiento; renovar a tiempo; alertas.
- SSL con Let's Encrypt/renovación automática; verificar renovación.
- NPM puede manejar certificados de sitios web; no de servidores de correo.
- No exponer datos de servidor en DNS/WHOIS más de lo necesario.
- Registrar los cambios de DNS y quién los aprobó.
- Los dominios gratis promocionales suelen limitar las extensiones (por ejemplo `.ONLINE`, `.SITE`, `.WEBSITE`, `.STORE`, `.UNO`) y excluir `.com.ar`/`.com`; verificar antes de comprar. Un dominio ya comprado se apunta con un registro A a la IP del servidor o se delega a los nameservers del proveedor.

### 13.4 Correo electrónico

- NPM **no hace correo**; Nginx solo HTTP/HTTPS.
- Para las casillas del cliente: proveedor externo (Zoho, Google Workspace, Microsoft 365) o una VM central de correo (Mailcow/Postfix+Dovecot).
- Con una sola IP, todo el correo entrante de varios dominios va a un servidor central; no se puede tener un servidor de correo por VM con puerto 25 entrante.
- Configurar MX, SPF, DKIM, DMARC y PTR/rDNS. Verificar entrega y spam.
- Para correo transaccional de Laravel, usar SMTP relay; no usar la casilla personal del dueño.
- El correo es un servicio aparte: precio, casillas, soporte, backups y límites definidos.
- No dar root al cliente para administrar el correo; se le puede dar un panel de casillas o gestionarlo el proveedor.
- Documentar cuentas/alias y quién las administra.

### 13.5 Seguridad del servidor

- SSH por llaves; deshabilitar password y root por contraseña.
- Firewall; solo puertos necesarios; 8006/panel de administración solo LAN/VPN/allowlist.
- 2FA en Proxmox, GitHub, correo y paneles.
- `fail2ban` o CrowdSec; actualización de sistema operativo/PHP/Laravel; hosts responsables.
- WebGUI de Proxmox no debe quedar expuesta a Internet.
- No usar contraseñas compartidas; rotar ante exposición.
- Monitoreo de SMART, temperatura, disco, memoria, CPU y servicios.
- No instalar software innecesario; usar cuentas/roles mínimos.
- Revisar logs y alertas; documentar incidentes.

### 13.6 Capacidad y performance

- Definir “1.000 usuarios”: concurrentes, totales, diarios. Si son concurrentes, prueba de carga.
- Medir: tiempo de respuesta, CPU/RAM, conexiones DB, ancho de banda, errores.
- Caché, CDN, índices, paginación, lazy loading, external media.
- No sobreasignar RAM/CPU/almacenamiento sin monitoreo.
- Plan de escalado: más RAM/CPU, separar DB, CDN, más IPs, VPS/dedicado.
- Documentar límites y cuellos de botella conocidos.
- Almacenamiento: no llenar con videos; usar YouTube/Instagram/Facebook.
- Backup capacity separate from data capacity.

### 13.7 Hosting reseller (resumen operativo)

- Cada cliente tiene su VM y su contrato de servicio.
- El costo del dedicado/Proxmox es interno; la propuesta muestra el servicio.
- Al menos 3 VMs para cubrir un dedicado; 4–5 para margen; no comprar para uno.
- No usar la mensualidad de un cliente para subsidiar otros proyectos sin asignación.
- SLA y soporte del hosting definidos por separado del desarrollo.
- Si el cliente pide root, se negocia; si no, dos administradores del panel.
- Correo y dominio se cotizan aparte según lo acordado.

---

## 14. Operación, incidentes, mantenimiento y soporte

### 14.1 Servicio de mantenimiento

Incluye, según contrato:

- Backups automáticos y verificación de restauración.
- Monitoreo de disponibilidad, SSL, disco, memoria y errores.
- Actualizaciones de seguridad de SO, PHP, Laravel y dependencias.
- Aplicación de parches y revisión de vulnerabilidades.
- Soporte técnico en el horario/horas acordadas (por ejemplo, 3 h/mes).
- Revisión y limpieza de logs.
- Reporte mensual al cliente.
- Restauración de backup si hace falta.

**No incluye** (salvo pacto):

- Carga de contenido.
- Diseño de banners.
- Nuevas funcionalidades.
- Rediseño.
- Horas extra de soporte.
- Correo (si no está contratado).
- Dominio (si no está incluido).
- Atención 24/7.
- Visitas presenciales.

### 14.2 SLA

Definir por escrito:

- Horario de atención.
- Tiempo de primera respuesta y de resolución objetivo.
- Severidades: crítico (sitio caído, seguridad, datos), alto, medio, bajo.
- Qué no es urgente.
- Canal de reporte.
- Excepciones (feriados, fuerza mayor, proveedor).
- No prometer 24/7 ni “cero caídas”.

### 14.3 Incidentes

1. Detectar y registrar (fecha, impacto, servicios).
2. Contener: aislar, desactivar, bloquear, no borrar evidencia.
3. Comunicar al cliente con honestidad y frecuencia acordada.
4. Restaurar desde backup o aplicar fix.
5. Verificar datos/integridad.
6. Documentar causa raíz y acciones.
7. Postmortem sin culpas; actualizar SOP y backlog.
8. Si hay datos personales comprometidos, evaluar obligaciones legales y notificación.

No hacer cambios grandes en producción durante un incidente sin backup/rollback.

### 14.4 Mantenimiento y facturación

- Facturación mensual adelantada; detalle de lo incluido.
- Registrar horas de soporte; avisar cuando se acerca el límite.
- Los cambios fuera de contrato se cotizan.
- Revisar anualmente precio/alcance; ajustes por inflación/dólar según contrato.
- No suspender un servicio sin procedimiento y aviso.

### 14.5 Fin de contrato

- Exportar datos/contenido en formato acordado.
- Transferir dominio/DNS a nombre del cliente.
- Entregar accesos, backups y documentación.
- Revocar accesos del proveedor si corresponde.
- Definir retención de copias.
- Registrar cierre y aprendizajes.

### 14.6 Comunicación con el cliente

- El cliente tiene un canal definido (email/WhatsApp/reunión). Las decisiones de alcance van por escrito y al SOW/HU.
- Una sola voz: el dueño/Product Owner. Los colaboradores no prometen fechas, precios ni funcionalidades.
- Reporte periódico acordado (semanal o por hito): avance, próximo, riesgos, decisiones pendientes.
- Malas noticias temprano: si algo se atrasa o cambia, se comunica antes de que el cliente lo descubra.
- Reuniones con acta breve (fecha, asistentes, decisiones, acciones).
- No discutir alcance/precio en caliente por chat. Se documenta y se cotiza.
- Confirmar por escrito el cierre de cada hito.
- Si el cliente no responde, registrar el recordatorio y la fecha; no asumir aprobación tácita sin acuerdo.

### 14.7 Capacitación y transferencia

- Al lanzar, capacitar a los administradores del cliente en el panel y en las tareas que harán.
- Entregar manual de usuario; si se graba la sesión, guardar enlace accesible.
- El cliente recibe sus cuentas de administrador; no recibe root salvo acuerdo.
- Entregar documentación técnica y accesos administrativos por canal seguro.
- Hacer una demo de las tareas críticas y una prueba de restauración de backup, si corresponde.
- Definir a quién contactar por soporte y en qué horario.
- Registrar aceptación y pendientes de capacitación.
- Revocar accesos de migración/pruebas que no correspondan.

---

## 15. Documentación y gestión del conocimiento

### 15.1 Estructura estándar de un proyecto

Copiar esta estructura al iniciar:

```text
README.md                  # qué es, cómo correr, estado, equipo, links
docs/
  sop/                     # copia de este SOP (interno)
  00-descubrimiento.md
  01-brief.md
  02-backlog.md            # o docs/hus/ con una HU por archivo
  03-requerimientos-no-funcionales.md
  04-mer.md                # MER + diccionario de datos
  05-adr/                  # ADR-001, ADR-002...
  06-sow.md
  07-plan-de-pruebas.md
  08-plan-de-despliegue.md
  09-manual-usuario.md
  10-manual-tecnico.md
  hus/
    README.md              # índice
    HU-XXX.md              # una HU por archivo
  plantillas/
```

El proyecto actual puede usar la numeración existente (`docs/00`–`docs/07`); no es obligatorio renombrar. Lo importante es que la información exista y sea encontrable.

### 15.2 Reglas de documentación

- Los documentos viven en el repo, versionados con el código.
- Cada PR actualiza la documentación afectada.
- Las decisiones importantes se registran como ADR.
- Los cambios de alcance se registran en el SOW/HU.
- No guardar secretos, credenciales ni datos personales innecesarios.
- Separar documentación **cliente** de documentación **interna**. Los costos, auditorías de servidores y planillas de margen no se comparten.
- El prototipo aprobado se archiva y se enlaza.
- El manual de usuario se escribe pensando en alguien no técnico.
- El manual técnico incluye: instalación, dependencias, entornos, backups, restauración, deploy, rollback, accesos (sin contraseñas) y contactos.
- Al cierre, archivar enlace/zip y verificar que se puede reconstruir el proyecto.

### 15.3 Interno vs cliente

| Tipo | Ejemplos | Se comparte con el cliente |
|---|---|---|
| Cliente | Brief, SOW, HUs aprobadas, prototipo, manual de usuario, políticas de privacidad | Sí, según corresponda |
| Interno | Costos del servidor, margen, planilla de hosting, auditoría técnica, ADR internos, este SOP | **No** |
| Confidencial | Credenciales, backups, datos personales, incidentes | Solo por canal seguro y autorizado |

No poner el nombre de otros clientes, sus costos ni sus proyectos en documentos del cliente.

---

## 16. Onboarding de colaboradores

### 16.1 Antes del primer día

- Firma de acuerdo de confidencialidad, si corresponde.
- Cuenta corporativa; 2FA; gestor de contraseñas.
- Acceso al repo y al tablero (no a producción).
- Lectura del SOP, brief, backlog, ADR, MER y prototipo.
- Asignación de un referente/mentor.
- Reunión de contexto de 30–60 minutos.

### 16.2 Primeros pasos

1. Leer este SOP y el `README.md` del proyecto.
2. Levantar el entorno local y correr tests.
3. Revisar el tablero y elegir una HU “Ready” pequeña.
4. Crear rama, implementar, escribir tests, abrir PR.
5. Recibir code review; corregir; integrar con CI verde.
6. Documentar lo aprendido y actualizar la HU.

### 16.3 Reglas para colaboradores

- No compartir credenciales ni usar cuentas de otros.
- No acceder a producción sin autorización.
- No descargar datos personales innecesariamente.
- No cambiar alcance, precio ni prioridades con el cliente.
- No integrar sin CI y revisión.
- Si algo no está documentado, preguntar y documentar.
- Reportar bloqueos temprano.
- Mantener el tablero y las HUs actualizados.
- Cuidar el trato con el cliente: el cliente habla con el dueño/PO, no con cualquier colaborador, salvo acuerdo.
- No prometer fechas, funcionalidades ni precios sin autorización.

### 16.4 Offboarding

- Revocar accesos (GitHub, correo, servidor, paneles, gestor).
- Rotar secretos compartidos.
- Transferir documentación y tareas abiertas.
- Registrar fecha y motivo.
- Verificar que no queden datos del cliente en equipos personales.

Usar [06-onboarding-colaborador.md](06-onboarding-colaborador.md).

---

## 17. Crecimiento y mejora continua

### 17.1 Cómo crecer sin romper la calidad

- Mantener el SOP y las plantillas en un repositorio central de la empresa.
- Cada proyecto nuevo copia las plantillas; no reinventar estructura.
- Medir: proyectos activos, horas de soporte, incidentes, márgenes, deuda técnica, satisfacción del cliente.
- Revisar capacidad antes de aceptar proyectos; no vender más de lo que se puede entregar.
- Contratar cuando el SOP y la demanda lo justifiquen. Primero proceso, luego persona.
- Roles y accesos documentados antes de que alguien empiece.
- Revisión de código y QA; no aceptar “lo hago solo y después vemos”.
- Casos de estudio y referidos; usar proyectos con permiso del cliente.
- No usar el abono de un cliente para financiar infraestructura de otros sin contabilidad.
- Revisar este SOP cada 3 meses o al cerrar un proyecto importante.
- Todo postmortem debe generar una regla o una plantilla nueva.

### 17.2 Rentabilidad

- Costos internos siempre registrados: servidor, dominios, backups, herramientas, impuestos, tiempo.
- Precio de desarrollo, mantenimiento, hosting y cambios separado.
- Punto de equilibrio del hosting: cantidad mínima de VMs/clientes para cubrir el dedicado y los backups.
- No comprar dedicado para un cliente; usar VPS o Proxmox hasta tener volumen.
- No bajar precio sin recortar alcance.
- Revisar tarifas periódicamente; actualizar por inflación/dólar según contrato.
- Un servicio de hosting barato no debe subsidiar el desarrollo ni al revés.
- Registrar horas reales; usarlas para estimar próximos proyectos.

### 17.3 Calidad y cultura

- Documentación clara; código legible; revisiones respetuosas.
- Errores reconocidos y corregidos; postmortems sin culpa.
- El cliente se entera de los riesgos por el dueño, no por un rumor.
- No se acepta trabajo fuera de alcance “porque es chiquito” sin registro.
- Se celebra la entrega, pero se mide la sostenibilidad.

---

## 18. Lecciones incorporadas del proyecto Campus/CIS

Estas son las lecciones que hoy ya están en este SOP. El detalle del proyecto está en [09-ANEXO-caso-campus-cis.md](09-ANEXO-caso-campus-cis.md).

| Aprendizaje | Regla que dejó |
|---|---|
| El cliente cambió el concepto de “club” a “campus con club dentro”. | El prototipo y los nombres se validan antes de codificar; los cambios de concepto actualizan brief, HUs y SOW. |
| El cliente pidió y luego quitó botones, formularios y funciones. | Mantener historial de versiones del prototipo; no sobrescribir lo aprobado; cada cambio de alcance se registra. |
| El hero del campus primero no se podía editar y luego sí. | No fijar decisiones de producto en el backlog sin fecha/versión; el backlog es vivo y versionado. |
| El cliente quería dos administradores y no root. | Los roles del sistema y los accesos se definen en la ficha; el cliente recibe panel, no root, salvo contrato. |
| Sin formularios para el club, pero posible planilla de cursos. | Las excepciones se analizan con privacidad, antispam y consentimiento; no se improvisan. |
| “1.000 usuarios” sin definir concurrencia. | Todo requisito de capacidad debe decir concurrentes/totales y tener prueba de carga si es concurrente. |
| Se pidió protección contra inyección SQL. | La seguridad se hace requisito explícito, con bindings, tests y revisión de código. |
| Se compartieron contraseñas por chat. | Las credenciales van al gestor y se rotan si se expusieron; SSH con llaves y 2FA. |
| El backup del Proxmox casero se llenaba y no tenía copia externa. | 3-2-1, retención, copia offsite, monitoreo de capacidad y restauración probada. |
| El NPM maneja sitios y certificados web. | NPM no es servidor de correo; el correo va por proveedor externo o servidor central. |
| Un solo IPv4 y varios dominios. | NPM para web; correo central/externo; no un servidor de correo por VM. |
| Se evaluó un hosting compartido y no daba control total (root, fail2ban, backups, CI). | El estándar Laravel va en VM/VPS/dedicado; shared solo para sitios simples sin esos requisitos. |
| El cliente pidió una VM/dedicado con control; el hosting es un negocio de reventa. | Separar costos internos del precio del servicio; vender VM administrada, no servidor exclusivo si no lo es. |
| Con un solo cliente no se cubre un dedicado. | No comprar dedicado hasta tener 3 o más VMs; planilla de punto de equilibrio. |
| El prototipo se veía distinto en Brave. | Evitar `ad-*`; no depender de `aspect-ratio`; probar Brave; usar dimensiones y data URI en prototipos. |
| Los videos y fotos pesados llenaban la base. | Medios externos (Instagram/Facebook/YouTube); guardar enlaces; paginación de 12; no subir videos propios sin aprobación. |
| El cliente quería dos paneles de administración. | El panel es para contenido; el root y la infraestructura son del proveedor; no se dan root por defecto. |
| El SOW y el prototipo eran la base del negocio. | No codificar sin Fase 2 y SOW firmado; el prototipo y el backlog son anexos. |

**Estado del proyecto al 2026-12-23:** prototipo v2.1 aprobado; backlog v0.3 (Opción B: v1 con Estadísticas; cursos/planilla v1.1); SOW v0.4; pago recibido; cliente no requiere factura; MER v0.2; capacidad 2 administradores + hasta 1.000 visitantes por mes; SQLi incorporado; CI en GitHub Actions, CD del prototipo activo y producción en Cloud Server; app Laravel pendiente; `main` sin branch protection por GitHub Free.

---

## 19. Plantillas

| Plantilla | Uso |
|---|---|
| [01-alta-proyecto.md](01-alta-proyecto.md) | Relevar todo al inicio de un proyecto |
| [02-HU.md](02-HU.md) | Registrar cada historia de usuario |
| [03-ADR.md](03-ADR.md) | Documentar una decisión técnica |
| [04-SOW.md](04-SOW.md) | Propuesta / contrato de servicios |
| [05-checklist-fase-2.md](05-checklist-fase-2.md) | Puerta de documentación antes de codificar |
| [06-onboarding-colaborador.md](06-onboarding-colaborador.md) | Incorporar a un colaborador |
| [07-PR.md](07-PR.md) | Descripción de pull request |
| [08-relevamiento-tecnico.md](08-relevamiento-tecnico.md) | Inventario y auditoría de servidor/VM/backups |
| [09-ANEXO-caso-campus-cis.md](09-ANEXO-caso-campus-cis.md) | Caso de estudio y lecciones del proyecto actual |
| [10-README-proyecto.md](10-README-proyecto.md) | README estándar para un proyecto nuevo |

---

## 20. Glosario

- **HU:** Historia de usuario.
- **ADR:** Architecture Decision Record.
- **MER:** Modelo Entidad-Relación.
- **SOW:** Statement of Work / propuesta contractual.
- **DoR / DoD:** Definition of Ready / Definition of Done.
- **CI / CD:** Integración continua / despliegue continuo.
- **SLA:** Acuerdo de nivel de servicio.
- **RBAC:** Control de acceso basado en roles.
- **MFA / 2FA:** Autenticación multifactor / de dos factores.
- **WAF:** Web Application Firewall.
- **DDoS:** Ataque de denegación de servicio distribuido.
- **NPM:** Nginx Proxy Manager (HTTP/HTTPS y certificados web).
- **PVE:** Proxmox Virtual Environment.
- **VM:** Máquina virtual.
- **PII:** Información personal identificable.
- **UAT:** Prueba de aceptación del usuario.
- **Smoke test:** Prueba rápida post-deploy.
- **Rollback:** Volver a una versión anterior.
- **Staging:** Entorno de pruebas.
- **Producción:** Entorno real del cliente.
- **Backup offsite:** Copia fuera del servidor principal.
- **3-2-1:** 3 copias, 2 medios, 1 fuera del sitio.
- **RTO / RPO:** Tiempo objetivo de recuperación / cantidad de datos que se puede perder.

---

## 21. Control de versiones del SOP

- **Dueño:** [Nombre].
- **Revisión:** cada 3 meses o al cerrar un proyecto importante.
- **Cambios:** registrar versión, fecha, cambio y responsable.
- **Distribución:** repositorio central de la empresa y copia en cada proyecto (carpeta interna).
- **Confidencialidad:** uso interno; no compartir con clientes.

| Versión | Fecha | Cambio |
|---|---|---|
| 1.0 | 2026-12-22 | Creación: integra Playbook, experiencia Campus/CIS, seguridad, HUs, infraestructura, hosting, onboarding y crecimiento. |

> **Si un proyecto enseña algo que este SOP no cubre, se agrega acá. El conocimiento no se queda en la cabeza de quien lo aprendió.**
