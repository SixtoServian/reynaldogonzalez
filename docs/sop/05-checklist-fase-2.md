# Checklist de Fase 2 — puerta de documentación

> **No se escribe código de producto hasta que este checklist esté cerrado** (o exista una excepción aprobada por el dueño, documentada y con fecha).  
> Copiar en cada proyecto y completar. La evidencia debe estar en el repositorio, no en la cabeza del equipo.

**Proyecto:** ____________________________________________________  
**Cliente:** _____________________________________________________  
**Fecha:** __________ · **Responsable:** ____________________________  
**Versión del SOW:** __________ · **Estado:** ☐ Abierto ☐ Cerrado

---

## 1. Negocio y alcance

- [ ] **Visión y objetivos** del producto (1 página).
- [ ] **Problema y usuarios** validados.
- [ ] **Alcance**: qué entra y qué **no** entra.
- [ ] **Stakeholders y roles** (usuario final, cliente, administrador, técnico).
- [ ] **Criterios de éxito** y métricas.
- [ ] **Reglas de negocio** explícitas.
- [ ] **Supuestos** y **restricciones**.
- [ ] **Riesgos** con impacto y mitigación.

## 2. Requerimientos

- [ ] **Backlog de HUs** con criterios de aceptación.
- [ ] HUs priorizadas con MoSCoW y release (v1 / v1.1).
- [ ] **Requerimientos no funcionales**: rendimiento, seguridad, usabilidad, accesibilidad, disponibilidad.
- [ ] **Capacidad** definida: “____ usuarios” = concurrentes / totales / mensuales.
- [ ] **Privacidad y datos personales**: qué se guarda, finalidad, retención.
- [ ] **Datos de menores** y autorizaciones de imagen.
- [ ] **Matriz de permisos** por rol.
- [ ] **Definición de Ready** y **Definición de Done**.
- [ ] **Glosario** de términos del dominio.

## 3. Diseño y prototipo

- [ ] **Wireframes/prototipo** de las pantallas principales.
- [ ] **Prototipo aprobado** por el cliente (versión, fecha, evidencia).
- [ ] **Marca**: logo vectorial, escudo, colores, tipografía, fondos.
- [ ] **Contenido**: textos, fotos, videos, datos de contacto, CV, redes.
- [ ] **Diseño responsive** y criterios de navegadores.
- [ ] **Accesibilidad** definida.
- [ ] **Aprobación de que el prototipo es la base** (lo que no esté es alcance nuevo).

## 4. Datos e ingeniería

- [ ] **MER** (Modelo Entidad-Relación).
- [ ] **Diccionario de datos**: tabla, campo, tipo, restricciones, descripción.
- [ ] **Normalización** justificada (1FN–4FN).
- [ ] **Claves foráneas, índices y unicidad** justificados.
- [ ] **Reglas de transacciones/concurrencia**.
- [ ] **Estrategia de migración/seeders**.
- [ ] **¿Hay migración de datos?** Plan y respaldo.
- [ ] **Diagrama de arquitectura** / capas.
- [ ] **ADR** de decisiones importantes.
- [ ] **Stack y versiones** fijados (PHP, Laravel, DB, Node, Tailwind).
- [ ] **Integraciones externas** y API keys (sin secretos en el repo).

## 5. Seguridad y privacidad

- [ ] Política de seguridad aplicada (sección 9 del SOP).
- [ ] **Inyección SQL**: ORM/query builder con bindings; tests; revisión.
- [ ] **XSS/CSRF** y cabeceras de seguridad.
- [ ] **Autenticación/2FA** y permisos.
- [ ] **Rate limiting**, bloqueo y antispam.
- [ ] **Validación de archivos** y re-encode.
- [ ] **Secretos** fuera del repo; gestor de credenciales.
- [ ] **Logs** fuera del público.
- [ ] **Backups** y restore definidos.
- [ ] **Privacidad, términos, consentimiento**.
- [ ] **No hay datos reales** en prototipo/staging.
- [ ] **Roles y accesos** definidos (cliente sin root por defecto).
- [ ] **Auditoría** definida para acciones sensibles.

## 6. Testing y calidad

- [ ] **Plan de pruebas** y matriz de casos.
- [ ] Pruebas automatizadas (unit/feature) planificadas.
- [ ] Cobertura objetivo acordada.
- [ ] CI (tests, lint, audit) definido.
- [ ] Pruebas manuales por rol y navegadores.
- [ ] Prueba de carga si hay requisito de concurrencia.
- [ ] Prueba de restaurar backup.
- [ ] Criterios de UAT.

## 7. Despliegue y operación

- [ ] **Plan de despliegue**.
- [ ] Staging y producción; dominio; HTTPS.
- [ ] Repositorio y CI/CD.
- [ ] Backups automáticos y offsite.
- [ ] Monitoreo y alertas.
- [ ] Plan de rollback.
- [ ] Usuario de deploy con privilegios mínimos.
- [ ] Documentación de emergencia.
- [ ] Manual de usuario / manual técnico (puede completarse al cierre, pero debe estar planificado).
- [ ] Capacitación y soporte.

## 8. Comercial y proyecto

- [ ] **SOW firmado**.
- [ ] **Anticipo** recibido.
- [ ] Presupuesto y cronograma.
- [ ] Plan de sprints y capacidad.
- [ ] Plan de comunicación y reuniones.
- [ ] Responsable de aprobaciones del cliente.
- [ ] Cómo se aprueban cambios y cómo se cobran.
- [ ] **Propiedad del dominio/contenido/código**.
- [ ] **Facturación** y condición fiscal.
- [ ] **Garantía** y SLA.
- [ ] Riesgos comerciales y de plazo.

## 9. Documentación

- [ ] Brief.
- [ ] Backlog.
- [ ] MER + diccionario.
- [ ] ADR.
- [ ] SOW.
- [ ] Plan de pruebas.
- [ ] Plan de despliegue.
- [ ] Plan de riesgos.
- [ ] Plan de comunicación.
- [ ] Glosario.
- [ ] DoD.
- [ ] Documentación del cliente (si aplica).
- [ ] Separación interno/cliente verificada.
- [ ] Sin secretos ni costos internos en documentos entregables.

## 10. Cierre de la puerta

- [ ] Todos los ítems anteriores están marcados o tienen una excepción aprobada.
- [ ] El cliente aprobó el prototipo por escrito.
- [ ] El SOW está firmado.
- [ ] El anticipo está registrado.
- [ ] El repo y CI están listos.
- [ ] El líder técnico revisó seguridad y arquitectura.
- [ ] El Product Owner revisó alcance y prioridades.

**Excepciones aprobadas:**

| Ítem | Motivo | Aprobó | Fecha | Mitigación |
|---|---|---|---|---|
| | | | | |

**Firmas:**

Product Owner: ______________________ Fecha: __________  
Líder técnico: _______________________ Fecha: __________  
Cliente (si corresponde): _____________ Fecha: __________

> **Recordatorio:** si falta un ítem, no se empieza a codificar. Si se decide avanzar igual, la decisión es del dueño, se documenta la excepción y se registra el riesgo asumido.
