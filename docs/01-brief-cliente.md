# Brief del cliente — Campus de Vóley Reynaldo González

> **Cambio de concepto (2026-12-16):** el sitio es del **Campus de Vóley Reynaldo González**.
> El **Club Independencia Star (CIS)** es el club de vóley dentro del campus: es una sección
> del sitio (`club.html`), con sus partidos, equipos, estadísticas e inscripciones.
> La parte de instituto, clases y capacitación docente pasa a las **actividades del campus**.
> El cliente pidió ver el prototipo antes de aprobar cualquier avance de desarrollo.


| | |
|---|---|
| **Cliente** | **Campus de Vóley Reynaldo González**. Dentro, el **Club Independencia Star (CIS)**. Formosa, Argentina. |
| **Proveedor** | Desarrollo + mantenimiento (un dev) |
| **Fecha / versión** | 2026-12-13 · v1 |
| **Estado** | Para validar con el cliente |
| **Fuente** | Entrevista de Fase 0 (`00-fase-0-entrevista.md`) |

## 1. Problema

El club **no tiene ningún canal digital propio**. No resuelve hoy el problema de ninguna forma: no hay web, ni sistema, ni proceso alternativo. Eso significa que no puede mostrar el club a sponsors, no puede avisar partidos y eventos, no conserva la historia de lo que pasa, y las familias no tienen dónde ver fotos, videos ni resultados.

No es un reemplazo de algo existente: es la **primera** presencia digital del club. No hay datos que migrar ni proceso previo que respetar.

## 2. Propuesta y modelo de negocio

La web es el **activo que sostiene un abono mensual de mantenimiento** (sitio + VM). El negocio del proveedor no es el desarrollo: es la recurrencia. Por eso el sitio debe ser barato de operar, fácil de respaldar y de actualizar, y el panel debe poder usarlo gente que no programa.

**Condición estructural:** la carga de contenido la hacen **3 operadores que designa el club** (distintos turnos). El proveedor no carga datos: desarrolla y mantiene.

**Límite comercial explícito:** la venta de publicidad la hacen el director y los vendedores del club. El sistema **no** gestiona la venta, el cobro ni la relación con el sponsor: solo **administra el espacio** (banner, link, vigencia, orden) y los operadores lo cargan. Todo lo que implique CRM, facturación o comisiones de sponsoreo queda fuera.

## 3. Usuarios y roles

| Rol | Quién | Permisos |
|---|---|---|
| **Técnico** | Dev / mantenimiento | Acceso técnico, backups, usuarios, configuración. No carga contenido. |
| **Operador** (×3) | Empleados del club, por turnos | Crear/editar/publicar contenidos, sponsors, avisos, formularios, stats. Sin configuración. |
| **Visitante** | Público, anónimo | Ver todo: publicidades con link, publicaciones, avisos, redes, estadísticas. Sin registro. |

Con 3 operadores en turnos distintos hace falta **autoría visible y auditoría**: quién creó, editó y publicó cada cosa.

## 4. Alcance propuesto para v1

| Prioridad | Incluye |
|---|---|
| **Must** | Público: home con publicidades laterales (cada banner linkea a la empresa), feed central de publicaciones con fotos y videos cortos, columna de avisos de próximos eventos, footer con redes y contacto, vista pública de estadísticas. Operadores: login, CRUD de publicaciones / avisos / publicidades / sponsors / links de YouTube, subida de imágenes y videos con validación, auditoría por usuario, 3 cuentas de operador. |
| **Should** | Formularios de inscripción a eventos con link público, listado de inscriptos y exportación CSV; galería con scroll infinito y lightbox; filtros por fecha/categoría; destacados. |
| **Could** | Carga de estadísticas por importación CSV; métricas de audiencia; newsletter; multi-idioma. |
| **Won't (v1)** | Registro/login de visitantes, pagos online, app nativa, comentarios, streaming propio, multi-club, edición de video en el servidor, gestión comercial de sponsors (venta, cobro, facturación, CRM). |

**Estadísticas:** se recomienda **v1.1**. En v1 se diseña el modelo de datos (jugadores, partidos, totales por jugador) y se implementa después, con carga por partido —nunca punto por punto—. Razón: es un módulo con MER propio y el abono no lo financia por adelantado.

## 5. Criterios de éxito

1. **Contrato de abono firmado y cobrado** (mensual, sitio + VM).
2. Los **3 operadores cargan contenido sin asistencia del dev** (medido: 2 semanas seguidas sin pedidos de ayuda).
3. Ritmo sostenido: **≥ 2 publicaciones por semana** y avisos actualizados antes de cada evento.
4. **Cero incidentes** que requieran intervención manual del dev por mes (backups y monitoreo automáticos).

## 6. Restricciones y supuestos

- **Plazo:** 2 meses desde la firma, con hitos Scrum de entrega y corrección. A confirmar con el cliente por escrito.
- **Infra:** VM propia en Proxmox (sin costo), DNS temporal No-IP, dominio propio a comprar después. HTTPS obligatorio.
- **Equipo:** un solo desarrollador (bus factor 1).
- **Presupuesto:** el cliente puede pagar y ofreció adelanto, pero **no hay precio definido**. Debe cerrarse antes de la Fase 5.
- **Contenido:** el club designa y paga a sus 3 operadores. Si no los designa, la web queda vacía y eso no es responsabilidad del dev.

## 7. Riesgos

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Web publicada y vacía | El abono no se justifica | Compromiso de contenido en el SOW + panel simple + carga inicial acompañada |
| Crecimiento de alcance (stats, formularios, videos) | Se come el margen del abono | MoSCoW cerrado + cambios por adenda |
| Videos en la VM (espacio y ancho de banda) | Costo oculto y caídas | Límite de duración/peso, compresión, poster, cuota de almacenamiento |
| Formularios públicos con datos de menores | Riesgo legal y spam | Campos mínimos, consentimiento del tutor, honeypot + rate limit, retención definida |
| Subidas maliciosas | Compromiso del servidor | Validación MIME/peso/dimensiones, re-encode, almacenamiento fuera del webroot |
| Bus factor 1 | El servicio se cae con el dev | Documentación, backups probados, accesos en sobre cerrado |

## 8. Decisiones pendientes (necesarias antes del backlog)

- **D1.** ¿Estadísticas en v1 con carga simple por partido, o v1.1? *(Recomendación: v1.1, modelo diseñado ahora.)*
- **D2.** ¿Formularios de inscripción en v1, con cupo y confirmación por mail? *(Recomendación: v1 sin mail automático, con cupo y CSV.)*
- **D3.** ~~Contacto de sponsors~~ **Resuelto:** la venta la hace el club; el sistema solo publica el banner con su link. El dev no recibe consultas ni gestiona la relación.

**Validación:** ☐ Cliente conforme · ☐ Ajustes · ☐ Firma
