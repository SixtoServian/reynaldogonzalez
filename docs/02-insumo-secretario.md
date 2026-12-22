# Insumo del secretario — pedidos nuevos (Fase 1, sin priorizar)

> **Nota (2026-12-22):** las menciones a MariaDB son del prototipo histórico. La decisión vigente para producción es **PostgreSQL 16+**; ver `docs/06-adr-002-cloud-server-inicial.md`.

Fecha: 2026-12-14. Fuente: mensaje que el secretario le pasó al presidente.
Estado: **insumo crudo**. No es el backlog: hay que decidir qué entra en v1 y qué no.

## 1. Lo que pidió, traducido

| ID | Pedido | Tipo | Estado en prototipo |
|---|---|---|---|
| RF-01 | Web con fotos y links a YouTube, Instagram y Facebook | Funcional | ✅ |
| RF-02 | Instituto de vóley: prepara chicas para competir, clases en gimnasios | Funcional | ✅ (sección Instituto) |
| RF-03 | Teléfonos del club para quien quiera entrenar | Funcional | ✅ (datos de ejemplo) |
| RF-04 | Tablas por categoría con la **posición** de cada jugadora | Funcional | ✅ (Estadísticas → Planteles) |
| RF-05 | El director dicta **charlas y capacitación a docentes** de vóley | Funcional | ✅ (sección Instituto) |
| RF-06 | Espacio para **sponsors** | Funcional | ✅ (franja lateral) |
| RF-07 | Renovación de fotos y videos cortos **lunes y jueves** | Operación | ⚠️ depende del club |
| RF-08 | Carga fácil por el director, desde celular o notebook | Funcional | ✅ (panel responsive) |
| RF-09 | Login para cargar; que no cargue cualquiera | Seguridad | ✅ (prototipo) |
| RF-10 | Galería **por día del mes** (1–31, hasta 15 fotos/día) | Funcional | ❌ |
| RF-11 | Galería **histórica** paginada (1–10), que no se borre | Funcional | ❌ |
| RF-12 | Responsive | No funcional | ✅ |
| RF-13 | Aparecer primero buscando "vóley" | SEO | ⚠️ no se garantiza |
| RF-14 | Seguridad: que no se ejecute código malicioso | Seguridad | Diseño |
| RF-15 | Aguantar mucha gente simultánea / no caerse | No funcional | Diseño |
| RF-16 | VPS + dominio, XAMPP local, "híbrido si cae la nube" | Arquitectura | A discutir |
| RF-17 | MVC, patrones, "sin deuda técnica" | Calidad | Laravel ya es MVC |
| RF-18 | Avisar páginas falsas / que engañan | Seguridad | **No viable como pedido** |
| RF-19 | MFA (autenticación multifactor) | Seguridad | ✅ / configurable |
| RF-20 | Paginación (dos galerías) | Funcional | Relacionado con RF-10/11 |

## 2. Mi lectura: qué acepto, qué ajusto, qué empujo para atrás

### Acepto y entra
- Instituto + capacitaciones + teléfonos + tablas de posiciones + sponsors: todo es contenido y ya está en el prototipo.
- Login con 3 operadores y auditoría. **MFA (TOTP) para operadores**: sí, es barato con Laravel y razonable.
- Carga desde el celular: el panel ya es responsive.
- Seguridad base: validación, XSS, CSRF, subida de archivos con MIME/peso/dimensiones, headers, HTTPS, rate limit, `composer audit`.
- Dos galerías: **"del mes"** y **"histórico"**. Es una decisión de producto; hay que definirla.

### Ajusto
- **Lunes y jueves**: exacto. Es un compromiso operativo que el club tiene que sostener (el secretario dice lunes y jueves). En el SOW debe quedar claro que la carga es del club, no del dev.
- **"El director" carga** vs. lo que ya hablamos (3 operadores). Hay que decidir: **3 operadores** con el director como uno de ellos, o director único. Cambia el diseño de roles.
- **"Borrar a los dos meses"** choca con "histórico que no se borra". Propongo: lo del mes se **archiva** automáticamente, no se borra; el histórico crece. Si de verdad se quiere borrar, hay que definir política y backup.
- **"15 fotos por día"**: no queda claro si es límite diario global, por evento o por publicación. Se define en el MER.
- **"Limitar la cantidad de gente a la vez"**: no hay un número mágico. Se define con **prueba de carga** sobre la VPS real (PHP-FPM + MariaDB), y se protege con nginx + rate limit + Cloudflare. Poner un número al azar es adivinar.
- **PHP 8.4.27 en la notebook**: bien (Laravel 13 soporta 8.3+). La VM tiene 8.5.13. No es problema, pero hay que fijar una versión en producción.

### Empujo para atrás (decir que no o reformular)
- **"Híbrido activo-activo con la base local"**: no funciona como lo imagina. La PC de casa está detrás de un router/NAT, no tiene la base sincronizada en tiempo real y un sistema así se parte en dos (split-brain). Alternativa seria: VPS primaria + backups automáticos + staging + restauración probada + página de mantenimiento. XAMPP es **solo desarrollo**. Si cae la nube, la solución es levantar el backup, no tener dos verdades.
- **"Que aparezca primero en Google buscando vóley"**: no se puede garantizar. Se trabaja SEO técnico (título, descripción, datos estructurados, velocidad, dominio propio, Google Business), pero el ranking es de Google. Prometerlo es mentirle al cliente.
- **"Avisar cuando una página es igual y engaña"**: un sitio web no puede detectar suplantaciones de terceros. Se mitiga con dominio propio, DMARC/SPF/DKIM, certificados, y monitoreo de dominios parecidos. No es una feature de Laravel.
- **"Sin deuda técnica"**: no es un requerimiento, es una práctica. Se cumple con revisiones, CI, tests y decisiones documentadas (ADR). No se firma.

## 3. Preguntas que hay que cerrar antes de las HUs

1. ¿El "instituto" es una escuela del club o una institución aparte? ¿Qué nombre y qué categorías tiene?
2. ¿Quién carga: director solo, o los 3 operadores por turno? ¿El director es operador?
3. Las dos galerías: ¿se borra lo del mes a los 2 meses o se archiva? ¿Quién puede borrar?
4. ¿"15 fotos por día" es límite global o por publicación? ¿Y los videos tienen límite?
5. ¿Qué días y quién es responsable de la renovación lunes/jueves? (para el SOW)
6. ¿El club ya tiene dominio, redes y teléfonos definitivos?
7. ¿MFA para los operadores es obligatorio? ¿Los visitantes no se registran?
8. "Híbrido": ¿qué quiere decir concretamente? (pedir ejemplo)
9. ¿Qué quiere decir "avisar si una página es igual"? (pedir ejemplo)
10. ¿"Posición" de las jugadoras: quién la carga y con qué frecuencia?

## 4. Impacto en el plan

- La v1 suma: Instituto, capacitaciones, teléfonos, tablas de posiciones y una sola franja de publicidad.
- **Fuera de v1, como mínimo:** galerías del mes/histórico (modelo de datos nuevo), MFA, anti-phishing,
  monitoreo de concurrencia, y cualquier solución "híbrida".
- El módulo de estadísticas ya estaba en v1.1; el secretario lo pide y refuerza que va en la entrega 2.
- El plazo de 2 meses no cambia, salvo que el cliente acepte recortar el alcance (no agregar).
