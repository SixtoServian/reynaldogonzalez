# Fase 0 — Entrevista de descubrimiento

> Registro literal de las respuestas del cliente. Fuente del brief (`01-brief-cliente.md`).
> Estado: **cerrada** — 6 de 6 preguntas respondidas.
>
> **Nomenclatura vigente (2026-12-13):** el rol `Admin` pasa a llamarse **Operador** y `SuperAdmin` pasa a **Técnico**, para evitar la confusión con "administrador de sistema". En las citas literales del cliente se conserva la palabra original.

## P1 — Cliente y contexto

**Respuesta (cliente):**
- El cliente es el **presidente y dueño** de un club de vóley: **Club Independencia** (nombre a confirmar).
- Disciplina única: **solo vóley**.
- No hay empleados ni área de prensa: el presidente carga la información él mismo.
- Roles que reconoce el cliente:
  - **1 administrador único** (el presidente): carga toda la información.
  - **Visitantes**: el resto. Solo miran, no interactúan.

**Datos que faltan de esta pregunta:** localidad, cantidad de socios, categorías (formativa/primera), historia del club.

## P2 — Cómo resuelve hoy el problema

**Respuesta (cliente):** "No lo resuelve de ninguna forma, por eso quiere implementar este medio."

**Lectura:** no hay sistema previo ni canal sustituto. Proyecto *greenfield* puro:
- No hay migración de datos ni convivencia con un sistema viejo.
- No hay línea base medible (no existe "antes" para comparar): el éxito se define por adopción y contenido, no por comparación con un proceso anterior.
- Riesgo principal: que la web se publique y quede vacía (problema de hábito de carga, no técnico).

**A confirmar:** si ya existen cuentas de Facebook / Instagram / WhatsApp del club (el footer las pide) o si hay que crearlas.

## P3 — Dolor / impacto

**Respuesta (cliente):** necesita la web para:
1. **Publicidad de sponsors** (monetizar / retener sponsors).
2. **Avisos de juegos y eventos**.
3. **Historia de lo que pasó en eventos** → publicación informativa, y que en *cada* publicación corran fotos y videos cortos.
4. **Sección de links a partidos completos en YouTube**.
5. **Vista de estadísticas y métricas de juegos y jugadores**.

**Lectura / alerta de alcance:** lo pedido ya no es "una galería", son **cuatro productos**:
| # | Producto | Complejidad |
|---|---|---|
| A | Portal de contenidos (noticias + media) + sponsors + avisos | Media |
| B | Galería de media (fotos / videos cortos) con scroll infinito | Media |
| C | Repositorio de links a YouTube (partidos completos) | Baja |
| D | Estadísticas de partidos y jugadores (planilla, sets, puntos, rankings) | **Alta** |

D es un sistema de datos deportivo: jugadores, partidos, sets, planilla, acumulados, ranking. No es "una vista", es un módulo con su propio MER y su propia carga (el presidente tendría que cargar punto por punto). Se decide en Fase 1 con MoSCoW, no ahora. Hipótesis de trabajo: D va a **v1.1**, salvo que el cliente ya tenga las planillas en algún formato.

**Impacto declarado:** el club necesita presencia propia y demostrable ante sponsors; hoy no tiene ningún canal.

## P4 — Criterio de éxito

**Respuesta (cliente):**
- El negocio no es la web: es el **abono mensual de mantenimiento** (web + VM). "Que el cliente se case conmigo y me pague una mensualidad, y a la larga ganar más."
- No quiere cobrar un pago único grande por el desarrollo: prefiere entrada baja y recurrencia.
- **Condición explícita:** el desarrollador **no** carga datos. La publicidad, los avisos y las publicaciones de partidos/eventos las hace **un usuario administrador que el club contrate** para esa tarea. El dev se dedica a desarrollo y mantenimiento.

**Lectura / consecuencias de diseño:**
1. **El producto es el servicio, no el sitio.** El sitio es el activo que justifica la mensualidad. Eso prioriza: bajo costo operativo, backups, monitoreo, actualizaciones de dependencias, documentación de traspaso y un panel que el *empleado del club* pueda usar sin llamar al dev.
2. **Roles pasan de 2 a 3:** `Técnico` (dev: acceso técnico, usuarios, backups) · `Operador` (empleado del club: contenido) · `Visitante` (anónimo). Corrige la respuesta de P1.
3. **La carga de contenido es un límite contractual**, no un detalle: si el club no contrata a nadie, la web se vacía y el cliente culpa al dev. Tiene que quedar escrito en el brief y en el SOW.
4. **Criterio de éxito real:** contrato de mantenimiento firmado + pago mensual sostenido + cero incidentes que requieran intervención manual del dev. Métricas de la web (visitas) son secundarias: sirven para justificarle el abono al club.
5. **Riesgo económico:** el módulo de estadísticas (P3-D) es trabajo no recurrente que no se cobra por adelantado. Baja el margen del abono durante meses. Refuerza la hipótesis de v1.1.

## P5 — Restricciones

**Respuesta (cliente):**
- **Plazo:** no se lo comunicó al cliente. Plan interno: **2 meses**, con **Scrum e hitos de entrega** para mostrar y corregir.
- **Presupuesto del cliente:** "no tiene problema de plata"; ya ofreció **dar un adelanto de lo que pida**. **Todavía no hay presupuesto armado** (no se lo pasó).
- **Infraestructura:** servidor propio en **Proxmox** → VM sin costo. DNS temporal en **No-IP**; dominio propio se compra después.
- **Restricción de negocio:** no hay precio de desarrollo ni de abono definido *antes* de construir.

**Lectura / riesgos:**
1. **El plazo de 2 meses es unilateral.** Si no está acordado con el cliente, cualquier demora no tiene consecuencia ni contención: se estira solo. Debe quedar en el SOW con fecha de inicio explícita.
2. **"No tiene problema de plata" no es un precio.** Sin número, cualquier alcance extra se negocia gratis. El presupuesto y el abono tienen que estar cerrados antes de la Fase 5, no después.
3. **Staging público desde la semana 1-2** es requisito, no lujo: el método de hitos depende de que el cliente *vea* avances. Con Proxmox alcanza; HTTPS en No-IP es viable por HTTP-01.
4. **No-IP es deuda técnica** conocida y aceptable a corto plazo; comprar dominio entra al plan de despliegue con fecha.

## P6 — Usuarios y roles

**Respuesta (cliente) — recorrido del visitante:**
- Ve las **publicidades**; cada imagen linkea a la empresa que publicita.
- Ve **publicaciones de eventos y partidos pasados** (contenido con media) en el centro.
- Ve **avisos de partidos y eventos próximos** (columna izquierda), que pueden incluir **links a formularios de inscripción** (charlas, eventos).
- Accede a las **redes sociales del club** desde el pie de página.
- Ve en **otra vista** las **métricas y estadísticas de partidos y jugadores**, públicas.

**Respuesta (cliente) — administración:**
- **3 operadores** (distintos turnos) cargan todo el contenido.
- Debe existir **registro de auditoría**: "ver quién hizo qué".
- El panel tiene que ser **usable por no programadores**: "crear publicación", "crear aviso", "crear publicidad".

**Corrección al brief:** desaparece el "admin único". Son **3 operadores + 1 técnico (dev)**. Concurrencia real: dos operadores pueden editar lo mismo en turnos distintos → se necesita autoría visible y log de cambios.

**Nuevo alcance detectado (no estaba en la idea original):**
- **E — Formularios de inscripción** a eventos, con link público y registro de inscriptos. Es un módulo propio: definición de campos, cupo, listado y exportación. Riesgo de spam (endpoint público) y de datos personales (menores de edad).
- **F — Auditoría** de acciones por usuario (quién creó/editó/publicó qué y cuándo).

**Sin responder todavía:** destino de las consultas de sponsors (WhatsApp del club o del dev); si los formularios necesitan cupo y confirmación por mail.
