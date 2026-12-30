# Anexo — Caso Campus de Vóley Reynaldo González / Club Independencia Star

> **Uso interno.** Documento de aprendizaje y contexto para colaboradores. No compartir con el cliente ni publicar.  
> Fecha: 2026-12-22 · Estado: proyecto en documentación, antes de código.

---

## 1. Resumen del proyecto

- **Cliente:** Campus de Vóley Reynaldo González.
- **Sección:** Club Independencia Star (CIS), el club de vóley dentro del campus.
- **Localidad:** Formosa, Argentina.
- **Concepto del sitio:** el **Campus** es la marca principal; el **CIS** es una sección con sus equipos, partidos, estadísticas, historia y contacto.
- **Prototipo vigente:** v2.1, aprobado por el cliente.
- **Backlog vigente:** v0.2, 24 HUs con criterios de aceptación.
- **Estado:** documentación; no se inició el código de producto. SOP de la empresa: v1.0.

## 2. Problema y propuesta

El campus/club no tenía canal digital propio. Se propuso un sitio institucional que:

- presente el campus y sus actividades;
- contenga la sección del CIS;
- publique sponsors, actividades, eventos, agenda, equipos y estadísticas;
- tenga un panel para que el cliente cargue contenido;
- sea operado y mantenido por el proveedor.

El negocio del proveedor es el servicio recurrente (hosting/mantenimiento) y el desarrollo; no la carga de contenido.

## 3. Roles y accesos

- **Visitante:** sin registro.
- **Administrador (×2):** dueño + persona designada. Gestionan contenido desde el panel Laravel.
- **Técnico (dev):** root/acceso al servidor, backups, configuración.
- El cliente **no recibe root**; recibe dos cuentas de administrador.
- La inscripción al club es presencial; no hay formulario público de inscripción.

## 4. Decisiones relevantes del cliente

- El menú del campus debe coincidir con las franjas: **Inicio, Actividades, Eventos, Contacto**.
- Se quitaron "Inscribite" y "Club Independencia Star" del menú principal; al CIS se entra por su bloque.
- El menú del CIS debe coincidir con sus franjas; "Inscribirme" va como ítem de menú hacia los datos de contacto.
- El hero del campus y el del CIS no tienen botones.
- **Logo y fondo del hero del campus y del CIS son editables desde el panel** (decisión 2026-12-22; reemplaza una restricción anterior).
- Actividades: hasta 4 burbujas en la home; CRUD; pueden ser próximos cursos; planilla de anotados a definir.
- Eventos/agenda del campus: CRUD.
- CIS: agenda de próximos partidos; actualidad paginada de 12 en 12; sin filtros; fotos/videos de Instagram/Facebook y videos de YouTube; no se almacenan medios propios.
- Equipos con foto y título (Sub 15, Sub 20, etc.).
- Estadísticas: enlace por equipo, jugadores, campeonatos vigentes, ganados/perdidos con fechas e historial con posición.
- Contacto: foto del dueño, CV en PDF, redes sociales; los logos enlazan a cada red.
- Publicidad lateral: CRUD; los mismos sponsors en campus y CIS.
- "Unirse" / inscripción: datos de contacto para entrevista personal, sin formulario.
- Login en `/logincampus`, sin botón visible; dos administradores.
- **Capacidad:** dos administradores y hasta 1.000 visitantes por mes; sin cuentas de visitante ni 1.000 concurrentes.
- **Seguridad:** protección contra inyección SQL; CI en GitHub Actions; CD del prototipo activo; producción en Cloud Server; app Laravel pendiente.

## 5. Alcance y prioridades

- **v1:** campus público, CIS público, admin, actividades, eventos, actualidad, agenda, equipos, contacto/CV/redes, publicidad, login/roles/auditoría, staging/CI.
- **v1.1 / condicional:** estadísticas completas, preinscripción a cursos con planilla, página de partidos completos, imágenes y permisos de menores.
- Las HUs condicionales siguen marcadas en el backlog; no se deben cerrar sin decisión.

## 6. Infraestructura y hosting

- El prototipo está en una VM del Proxmox casero.
- El Proxmox casero se usa para **staging/CI/CD**, no para producción de clientes.
- Se evaluó un servidor dedicado con Proxmox para alojar varias VMs.
- **NPM** (Nginx Proxy Manager) administra dominios y certificados web.
- **NPM no maneja correo**: para casillas se usa proveedor externo o un servidor de correo central.
- Un solo IPv4: todos los dominios web comparten NPM; el correo entra por un servidor central o proveedor externo. No se puede tener un servidor de correo por VM con una sola IP.
- El correo y el dominio se cotizan/definen aparte.
- **Hosting reseller:** se cobra el servicio de VM, no el costo del servidor. El costo del dedicado, setup, backups, dominios, correo, soporte e impuestos se lleva en planilla interna. No se muestra en el SOW.
- **No comprar dedicado para un solo cliente.** Con 100.000/mes por VM, 1 cliente pierde; 2 apenas cubren; 3–4 empiezan a dejar margen. El modelo vigente (2026-12): 100.000/mes por VM, dominio/config 50.000–100.000, desarrollo aparte, modificaciones aparte, correo aparte; root según negociación; campus sin root.
- Los backups del casero revelaron riesgos: sin retención configurada, sin copia externa, disco de backup único y HDD viejo. Debe aplicarse 3-2-1, retención y restauración probada.
- SSH del casero tenía contraseña y root habilitados; debe migrar a llaves/2FA. 

## 7. Comercial

- Desarrollo: pago único.
- Hosting/VM: 100.000/mes (solo alojamiento).
- Configuración de dominio: 50.000–100.000 (pago único), aparte del registro/renovación.
- Mantenimiento: definir si va separado o incluido; no confundir con alojamiento.
- Modificaciones: aparte, por hora o presupuesto.
- Correo: aparte.
- El cliente no ve el costo del dedicado/Proxmox ni la compra del servidor.
- No vender un servidor dedicado exclusivo si es una VM compartida.
- El dominio debe quedar a nombre del cliente.
- No usar el abono de un cliente para financiar la infraestructura de otros sin asignación.

## 8. Lo que aprendimos

| Aprendizaje | Dónde quedó en el SOP |
|---|---|
| El cliente puede cambiar el concepto y el alcance varias veces; el prototipo y los nombres deben validarse antes de codificar. | Fases 0–3, sección 6, control de cambios |
| El prototipo se ve distinto en Brave por `ad-*`; `aspect-ratio` puede fallar. | Sección 6.2 |
| Los medios pesados no van en la base; usar enlaces a Instagram/Facebook/YouTube. | Sección 8.5, 13 |
| El backup local sin retención ni offsite se llena y no protege. | Sección 13.2 |
| NPM no es servidor de correo. | Sección 13.4 |
| Un solo IPv4 obliga a un correo central/externo, no uno por VM. | Sección 13.4 |
| Cliente sin root, dos administradores; la seguridad no es esconder la URL. | Secciones 2, 9 |
| 2FA, SSH con llaves, rate limit y WAF son la protección real. | Sección 9 |
| El login oculto no reemplaza autenticación. | Sección 9.1 |
| El hosting reseller se cobra como servicio; el costo del servidor es interno. | Sección 5.2, 13.7 |
| Con un solo cliente no se justifica un dedicado. | Sección 5.2, 17.2 |
| Capacidad definida: 2 administradores + hasta 1.000 visitantes/mes; no 1.000 concurrentes. | Sección 8.5 |
| Inyección SQL: bindings, tests y revisión. | Sección 9.2 |
| El SQL/ORM no se usa con concatenación; el usuario de BD es mínimo. | Sección 9.2 |
| No hay código sin Fase 2, SOW y anticipo. | Secciones 3, 5 |
| El mantenimiento y el hosting se cotizan por separado. | Sección 5 |
| El cliente carga el contenido; si lo hace el dev, se cobra. | Sección 5.3, 14.1 |
| No prometer ranking, 24/7, anti-phishing, híbrido activo-activo ni cambios ilimitados. | Sección 5.3 |
| No mostrar costos internos ni nombre de otros clientes en documentos del cliente. | Sección 15.3 |
| Los colaboradores necesitan una HU que se entienda sin contexto oral. | Sección 7 |
| Las decisiones de seguridad y arquitectura van a ADR. | Sección 7.6, 15 |
| Un ADR y un MER no son burocracia: evitan decisiones ocultas. | Secciones 7, 15 |

## 9. Documentos del proyecto

- `docs/00-fase-0-entrevista.md` — descubrimiento.
- `docs/01-brief-cliente.md` — brief (desactualizado en algunos puntos; el backlog v0.2 y el prototipo v2.1 mandan).
- `docs/02-insumo-secretario.md` — pedidos iniciales y descartes.
- `docs/03-entrevista-presupuesto.md` — entrevista, presupuesto y condiciones.
- `docs/04-backlog-hus.md` — 24 HUs, v0.2.
- `docs/05-ficha-datos-cliente.md` — ficha para completar.
- `docs/06-adr-001-infraestructura-vm.md` — ADR de infraestructura.
- `docs/07-auditoria-proxmox-casero.md` — auditoría del servidor casero.
- `docs/prototipo/` — prototipos y README de versiones.
- `docs/sop/` — este SOP y plantillas.

## 10. Pendientes antes de código

1. Capacidad definida: dos administradores y hasta 1.000 visitantes por mes; no 1.000 concurrentes.
2. Revisar el SOP de seguridad del cliente, si existe; el SOP de la empresa ya está en `docs/sop/`.
3. Repositorio GitHub privado y acceso de colaboradores: definido.
4. Cerrar las HUs condicionales: cursos/planilla (v1.1), actualidad embebida, partidos y menores. Estadísticas ya está en v1 (Opción B).
5. SOW firmado y anticipo.
6. Configurar CI/CD y staging en el Proxmox casero.
7. Completar la ficha de datos reales (logo vectorial, fotos, CV, redes, contactos, autorizaciones).

## 11. Recomendación para un colaborador que se suma

1. Leer este anexo y el SOP.
2. Leer el backlog v0.2 y el prototipo v2.1.
3. Revisar los ADR y la auditoría del servidor para entender la infraestructura.
4. No tocar el servidor casero sin autorización.
5. No asumir que una decisión del backlog está cerrada si tiene ⚠️.
6. Preguntar antes de implementar; actualizar la documentación con la respuesta.
