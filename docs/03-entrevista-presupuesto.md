# Entrevista con el cliente y presupuesto orientativo

**Cliente:** Campus de Vóley Reynaldo González → Club Independencia Star  
**Fecha:** 2026-12-17 · **Estado:** guía para la entrevista personal  
**Base:** prototipo v2.1 aprobado por el cliente

---

## 1. Objetivo de la entrevista

No es vender de nuevo el prototipo: es **cerrar alcance, roles, infraestructura y números** para poder firmar.  
La reunión debería salir con:

- alcance y exclusiones confirmados;
- quién carga contenido y con qué cadencia;
- quién firma, quién paga y qué presupuesto hay;
- decisión sobre hosting, dominio y mantenimiento;
- fecha y próximo paso (SOW + presupuesto en 48 h).

**No cierres el precio definitivo sin el alcance escrito.** Llevá rangos y decí que el número final va en el SOW.

---

## 2. Preguntas clave

### Bloque A — Alcance y negocio (las que definen el precio)

1. **¿Aprobás el prototipo tal como está? ¿Qué cambiarías antes de firmar?**  
   Es la línea base. Todo lo que no esté acá es una modificación con costo.

2. **¿El campus va a tener más clubes o actividades además de Independencia Star en los próximos 12 meses?**  
   Define si construimos un sitio y una sección, o una plataforma con varias secciones. No lo resuelvas a ciegas: puede cambiar el modelo de datos.

3. **¿El nombre y el logo definitivos son "Campus de Vóley Reynaldo González" y "Club Independencia Star"? ¿Tenés los archivos originales (vector/SVG/AI) y los colores?**  
   Evita rehacer marca cuando el sitio ya esté hecho. Pedí también autorización de uso de la foto del dueño.

4. **¿Quién es el dueño del dominio y de la cuenta del servidor? ¿Querés que el hosting quede a nombre del campus o bajo mi administración?**  
   Impacta directamente en el abono y en la continuidad. El dominio debería quedar a nombre del cliente.

5. **¿Quién firma el contrato y quién paga? ¿Hay comisión directiva que también decide?**  
   El que no firma puede después pedir cambios. Si hay comisión, pedí que al menos uno firme y que el circuito de aprobación sea claro.

6. **¿Qué presupuesto tienen pensado para el desarrollo y cuánto por mes para mantenimiento?**  
   No para bajar el precio, sino para ajustar alcance. Si el número no llega, se recorta algo (estadísticas, horas de soporte, VPS) sin regalar trabajo.

7. **¿Cuándo quieren lanzar? ¿Hay un torneo, evento o fecha fija que usemos como hito?**  
   El plazo de 2 meses tiene que quedar escrito con fecha de inicio y dueño de cada aprobación.

### Bloque B — Contenido y operación

8. **¿Quiénes van a cargar contenido: el director, los tres operadores, o una sola persona? ¿Ya los tenés?**  
   El club debe designar y capacitar a los operadores. Si no los designa, la web queda vacía y el que queda mal es el desarrollador.

9. **¿Qué días y cuántas fotos/videos van a subir por semana? ¿Tienen material acumulado? ¿Los videos son cortos o enlaces a YouTube?**  
   Define almacenamiento, costos y si el sitio va a necesitar cuota. La cadencia de lunes y jueves es un compromiso del club.

10. **¿Quién saca las fotos y los videos? ¿Son del club o de un fotógrafo? ¿Cómo se autoriza la imagen de las chicas y chicos?**  
    Pregunta obligatoria. El club debe tener autorización de padres/tutores para publicar imágenes de menores. Dejalo por escrito.

11. **En las tablas de posiciones, ¿se publican nombres completos, nombre y número, o iniciales? ¿La autorización de menores cubre eso?**  
    El secretario pidió tablas con nombre y posición. Los nombres de menores son un dato sensible: definí qué se publica.

12. **¿Quién carga las estadísticas y posiciones? ¿Tienen planillas? ¿Cada cuánto se actualizan?**  
    El módulo de estadísticas es trabajo aparte y depende de que alguien cargue datos por partido. Si no hay alguien, no lo vendas como incluido en v1.

13. **¿Las inscripciones y eventos siguen siendo presenciales? ¿Quién atiende, qué documentación piden y en qué horario? ¿Los sponsors los vende el club?**  
    Ésta es la información real que va en la página. Confirma que no hay formularios por ahora.

14. **¿Cuántos sponsors hay, quién les arma el banner y con qué vigencia? ¿Querés medir clics o visitas?**  
    El club vende; el sistema publica. Si quieren métricas por sponsor, es una funcionalidad extra (analytics, no v1).

15. **¿Cuáles son las redes y el canal de YouTube? ¿Quién los administra? ¿Embebemos videos o solo links?**  
    Define integración, permisos y quién mantiene el contenido de video.

### Bloque C — Infraestructura, seguridad y mantenimiento

16. **¿Querés que el sitio esté en mi Proxmox o preferís una VPS contratada por el campus? ¿Quién paga el dominio y la VPS?**  
    El abono cambia si el hosting lo pongo yo o si el cliente tiene su infraestructura. No mezcles el precio de hosting con el de mantenimiento sin aclararlo.

17. **El "sistema híbrido" que mencionó el secretario: ¿qué necesita exactamente si la nube se cae? ¿Cuánto tiempo puede estar offline?**  
    Escuchá primero. Después explicá que no hay dos bases activas; lo correcto es backup + restore + staging + página de mantenimiento. Si insiste, cotizalo como proyecto aparte y con advertencia.

18. **¿Quieren MFA obligatorio para los operadores? ¿Quién administra las cuentas? ¿Los visitantes no se registran?**  
    MFA para 3 operadores es razonable. Los visitantes anónimos no necesitan cuenta.

19. **¿Quién escribe y aprueba el contenido? ¿El director solo o hay revisión de comisión? ¿En cuánto tiempo aprueban?**  
    Impacta en los hitos: si la aprobación tarda, el plazo se corre y no es por el desarrollo.

20. **¿Qué esperan del mantenimiento: respuesta en 24 h, en 8 h, teléfono? ¿Qué consideran una urgencia?**  
    Definí SLA. No prometas 24/7. Un sitio puede caer un domingo; el acuerdo tiene que decir qué se considera crítico y qué no.

### Bloque D — Cierre

21. **¿Quiénes son los operadores y cuándo podemos hacer la capacitación? ¿Me pueden pasar sus contactos?**  
    El entrenamiento es parte de la entrega; si no hay operadores, no se puede probar el panel con contenido real.

22. **¿Me pasás el material real: logo vectorial, fotos, teléfonos, correo, dirección, redes, textos y el dominio?**  
    Lista de materiales a pedir. Sin esto, el prototipo no se convierte en sitio.

23. **¿Podemos trabajar con hitos cada 2 semanas y una reunión de aprobación de 30 minutos?**  
    Si acepta, dejalo en el SOW. Si no acepta, el riesgo de "no era eso" se multiplica.

---

## 3. Las 8 que no pueden faltar

Si la entrevista se acorta, preguntá sí o sí:

1. Aprobación del prototipo y cambios antes de firmar.
2. Quién carga contenido y cuándo.
3. Autorización de imágenes de menores y nombres en las tablas.
4. Estadísticas: quién carga y cada cuánto (o se va a v1.1).
5. Hosting/dominio: quién los tiene y quién paga.
6. Presupuesto y quién firma/paga.
7. Mantenimiento: qué esperan y qué SLA.
8. Fecha de entrega y disponibilidad para aprobar hitos.

---

## 4. Estimación de inversión

> Valores de referencia a diciembre de 2026, para Argentina. Sirven para conversar y presentar un rango; el número final va en el SOW. Si cotizás en USD, usá el equivalente al tipo de cambio del día de la firma y revisalo.

### 4.1 Desarrollo (pago único)

**Supuestos de alcance:** campus + sección del club, panel para 3 operadores, auditoría, subida de imágenes y videos, galerías, eventos, sponsors, equipos, links a YouTube, seguridad, responsive, deploy, capacitación y 60 días de garantía. **No incluye** módulo de estadísticas, formularios, pagos online, app, multi-club ni carga de contenido.

| Concepto | Horas estimadas | Rango | Recomendado |
|---|---:|---|---|
| Desarrollo v1 (sitio + panel + deploy) | 180–220 h | ARS 4.000.000 – 5.000.000 | **ARS 4.500.000** |
| Módulo de estadísticas (v1.1) | +25–40 h | ARS 500.000 – 800.000 | **ARS 650.000** |
| Equivalente en USD (referencia) | — | USD 2.500 – 3.000 | **USD ~2.700** |

**Cálculo interno:** 200 h × ARS 20.000/h = ARS 4.000.000, más 15% de contingencia y riesgo de precio fijo ≈ ARS 4.600.000.  
**Piso:** si el proyecto se recorta, no bajar de **ARS 3.600.000** por el alcance completo del prototipo. Si tu tarifa es distinta, usá la fórmula: **(horas × tarifa) × 1,15**.

### 4.2 Mantenimiento mensual

| Modalidad | Rango | Recomendado |
|---|---|---|
| Hosting en mi Proxmox + mantenimiento (3 h de soporte/mes) | ARS 250.000 – 350.000/mes | **ARS 300.000/mes** |
| Solo mantenimiento, con VPS del cliente | ARS 140.000 – 200.000/mes | **ARS 170.000/mes** |
| VPS en la nube administrada por mí (incluye costo del VPS) | ARS 320.000 – 420.000/mes | **ARS 360.000/mes** |

**Incluye:** VM/hosting (si corresponde), SSL, DNS, backups automáticos con copia fuera del servidor, monitoreo de disponibilidad, actualizaciones de seguridad de sistema operativo/PHP/Laravel/dependencias, 3 h de soporte técnico/mes, restauración de backup probada cada 60 días y hasta 20 GB de media.  
**No incluye:** carga de contenido, diseño de banners, nuevas funcionalidades, rediseño, dominio (lo compra el cliente), cuentas de correo, ni horas de soporte extra.

**Extras:** hora de soporte adicional **ARS 25.000–30.000**; almacenamiento extra a definir; urgencias fuera de horario con recargo.  
**Reajuste:** cada 3 meses por IPC o por dólar, según cómo cotices.  
**Contrato:** recomendado 12 meses, con aviso de 30 días para baja. Si el cliente no firma un plazo mínimo, es probable que use el desarrollo y se vaya al mes 2.

> **El abono no es "el costo del servidor".** El servidor es una parte. El precio cubre que el sitio esté actualizado, respaldado, monitoreado y con alguien que responda cuando falla. Si el cliente dice "pero si el servidor es tuyo", respondé con el detalle de lo que incluye el servicio.

### 4.3 Modificaciones

| Concepto | Tarifa / regla |
|---|---|
| Hora de cambio (nueva funcionalidad, nueva sección, cambio de diseño) | **ARS 25.000 – 35.000/h** · recomendado **ARS 30.000/h** |
| Mínimo facturable | **1 hora** por pedido |
| Urgencia (para ayer, fin de semana, feriado) | +50% |
| Bolsa de 10 horas | ARS 270.000 (10% de descuento) |
| Bug de algo acordado | Gratis durante los 60 días de garantía; después, dentro de las horas de mantenimiento |
| Cambio de texto/foto/evento/sponsor | Lo hace el operador; si lo hace el dev, mínimo 1 h |
| Módulo nuevo o rediseño | Presupuesto aparte, 50% al aprobar |

**Regla:** todo cambio se **cotiza antes** de hacerlo, por escrito y con horas estimadas. Nada de "lo vemos y después te pago".

**Ejemplos para tener a mano:**
- Agregar una página nueva: 4–8 h → ARS 120.000–240.000.
- Cambiar el diseño de una sección: 3–6 h → ARS 90.000–180.000.
- Formulario público de inscripción (si algún día lo piden): módulo aparte, con antispam y rate limiting; 20–40 h, no incluido en v1.
- Rediseño completo: proyecto nuevo.

---

## 5. Condiciones comerciales recomendadas

- **Anticipo:** 40% al firmar el SOW; 30% al aprobar el staging; 30% al lanzar.  
  El cliente ya ofreció adelanto: aceptalo, pero como **pago contra contrato**, no como "arrancamos y vemos".
- **Mantenimiento:** factura mensual adelantada; empieza al lanzar. Si el cliente quiere empezar antes, se cobra desde el inicio del hosting.
- **Presupuesto cerrado:** el precio incluye el alcance del SOW. Todo lo que no está, se cotiza.
- **Facturación:** aclarar si el precio incluye IVA y qué comprobante necesita el cliente. Si estás en monotributo, consultá cómo facturar.
- **Propiedad:** el cliente es dueño del contenido y del dominio; el código se licencia o se transfiere al finalizar el pago, según lo que firmen. Dejalo escrito.
- **Garantía:** 60 días por bugs del alcance. Después, mantenimiento.
- **Cancelación:** aviso de 30 días; si cancela antes de terminar la etapa, se cobra lo trabajado y el anticipo no se devuelve.
- **Aumento:** cláusula trimestral por IPC o dólar.
- **No trabajes sin SOW firmado y sin primer pago.** El prototipo ya está aprobado: usalo como anexo del SOW.

### Si el cliente pregunta el precio en la reunión

> "Con el alcance que aprobaste, el desarrollo está entre 4 y 5 millones de pesos, según los últimos detalles. El mantenimiento, con hosting, backups, seguridad, monitoreo y 3 horas de soporte, está entre 250 y 350 mil por mes. Los cambios fuera de alcance se cotizan a 30 mil la hora, con mínimo de una hora. Te lo detallo por escrito en el SOW y lo firmamos."

No des el piso si no hace falta. Si pide descuento, **recortá alcance** (estadísticas para v1.1, menos horas de soporte, VPS del cliente) en vez de bajar la mensualidad.

### Modelo alternativo (si insiste en no pagar desarrollo aparte)

Se puede pasar todo a una mensualidad, pero es **financiar el desarrollo**:  
por ejemplo, ARS 650.000/mes durante 24 meses (15,6 millones).  
No es recomendable sin contrato de 24 meses, garantía y cláusula de salida. Si el cliente deja de pagar en el mes 3, el desarrollo queda regalado. Si aun así lo querés ofrecer, cobrá una cuota inicial y exigí permanencia mínima.

---

## 6. Límites: lo que no hay que prometer

- **"Sistema híbrido activo-activo con base local"**: no es viable. La PC está detrás de un router, no sincroniza en tiempo real y se generan dos verdades. Ofrecé backup + restore + staging + página de mantenimiento.
- **"Primero en Google buscando vóley"**: no se puede garantizar. Hacé SEO técnico (título, descripción, datos estructurados, velocidad, dominio, Google Business) pero no prometas ranking.
- **"Avisar si una página es igual y engaña"**: un sitio no detecta suplantadores. Se mitiga con dominio propio, DMARC/SPF/DKIM y monitoreo.
- **"Sin deuda técnica"**: es una práctica, no un requisito. Se sostiene con revisión, CI y tests.
- **"Soporte 24/7"**: por defecto no. Definí horario y SLA.
- **"Cambios ilimitados"**: no. El abono incluye 3 h/mes; el resto se cobra.
- **"Yo cargo el contenido"**: no lo incluyas. La carga es del club (3 operadores). Si algún día lo hacés, cobralo aparte.
- **"Formularios públicos"**: si el cliente insiste, es un módulo con antispam, rate limit, validación y protección de datos; cotizalo aparte. Hoy no van.

---

## 7. Materiales a pedir en la entrevista

- Logo del campus en vector (SVG/AI/PDF) y colores exactos.
- Escudo del Club Independencia Star en vector.
- Fotos reales del campus/club (con autorización de imagen de menores).
- Teléfonos, WhatsApp, correo, dirección y redes sociales.
- Fechas y horarios de atención para inscripciones presenciales.
- Documentación que piden para anotarse.
- Lista de los 3 operadores, con contacto y turno.
- Canal de YouTube y redes.
- Lista de sponsors, logos, links y vigencia.
- Dominio deseado y quién lo registrará.
- Datos de la VPS si el cliente decide tenerla.

---

## 8. Cómo cerrar la entrevista

1. Repetí en voz alta el alcance acordado, las exclusiones y la fecha de inicio.
2. Confirmá quién firma, quién paga y cuándo.
3. Decile que enviás el **SOW + presupuesto** en 48 horas.
4. Pedile un correo y una fecha límite para responder.
5. Si el cliente da el OK, acordá **fecha de firma** y **fecha de pago del anticipo**.
6. No arranques a programar hasta tener el SOW firmado y el anticipo.
