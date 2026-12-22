# Onboarding de colaborador/a

> **Uso interno.** El objetivo es que una persona nueva entienda el proyecto y pueda aportar sin depender de la memoria de otro.  
> No se entregan credenciales de producción ni root el primer día. Primero lectura, entorno local y una HU acotada.

**Colaborador/a:** _____________________________________________  
**Proyecto:** __________________________________________________  
**Fecha de inicio:** __________ · **Referente/mentor:** ______________  
**Rol:** ________________________________________________________

---

## 1. Antes del primer día

- [ ] Acuerdo de confidencialidad firmado (si aplica).
- [ ] Cuenta corporativa y 2FA.
- [ ] Acceso al gestor de contraseñas.
- [ ] Acceso al repositorio de GitHub (según rol).
- [ ] Acceso al tablero de tareas.
- [ ] Invitación a la reunión de contexto.
- [ ] Lectura previa del SOP y del README del proyecto.
- [ ] Referente asignado.

## 2. Lectura mínima (primer día)

- [ ] Este SOP.
- [ ] `README.md` del proyecto.
- [ ] Brief del cliente.
- [ ] Backlog de HUs (al menos las de la release actual).
- [ ] MER y diccionario de datos.
- [ ] ADR relevantes.
- [ ] Prototipo aprobado.
- [ ] Política de seguridad (sección 9 del SOP).
- [ ] Último informe de estado/sprint.

## 3. Accesos y seguridad

- [ ] Cuenta de GitHub con 2FA.
- [ ] Repositorio (lectura/escritura según rol).
- [ ] Tablero/gestión de tareas.
- [ ] Entorno local de desarrollo.
- [ ] Acceso de lectura a staging (si corresponde).
- [ ] **No** acceso a producción el primer día.
- [ ] **No** root.
- [ ] Contraseñas por gestor; nunca por chat/email.
- [ ] Conocer procedimiento si se expone una credencial.

## 4. Entorno local

Verificar y documentar:

- Versión de PHP: __________
- Versión de Laravel: __________
- Base de datos: __________
- Node / npm: __________
- Composer: __________
- Repositorio: `git clone <url>`
- Instalación: `<comandos>`
- `.env`: copiar de `.env.example`; valores de desarrollo.
- Migraciones: `<comando>`
- Seeders/factories: `<comando>`
- Tests: `<comando>`
- Lint: `<comando>`
- Build frontend: `<comando>`
- Levantar la app: `<comando>`

Si algo no funciona, actualizar el README con la solución. No dejar el conocimiento solo en Slack.

## 5. Cómo se trabaja

- El tablero tiene prioridades y estado.
- Una rama por HU; PR chico y con descripción.
- No integrar sin CI y revisión.
- Actualizar la HU y la documentación en el mismo PR.
- Reportar bloqueos temprano.
- Las decisiones de arquitectura van a un ADR.
- Los cambios de alcance los conversa el dueño/PO con el cliente, no el colaborador.
- No prometer fechas, funcionalidades ni precios al cliente.
- El canal con el cliente es el definido por el dueño.

## 6. Primera tarea

- [ ] Elegir una HU en estado **Ready** de baja complejidad.
- [ ] Leerla completa y sus enlaces.
- [ ] Reproducir el entorno.
- [ ] Implementar.
- [ ] Escribir/actualizar tests.
- [ ] Abrir PR y pedir revisión.
- [ ] Corregir observaciones.
- [ ] Integrar con CI verde.
- [ ] Verificar en staging si corresponde.
- [ ] Actualizar la HU con evidencia.

## 7. Comunicación

- Canal principal: _____________________________________________
- Reuniones: __________________________________________________
- Horario de disponibilidad: ___________________________________
- Escalamiento: _______________________________________________
- Contacto del referente: ______________________________________
- Contacto del dueño/PO: _______________________________________

## 8. Reglas de seguridad y confidencialidad

- No descargar datos de clientes a dispositivos personales sin autorización.
- No usar datos reales en local ni en tests.
- No compartir capturas con datos personales.
- No publicar información del cliente en redes.
- No usar herramientas de IA con secretos/datos personales.
- No instalar software no autorizado en servidores.
- No modificar producción ni DNS sin autorización.
- Reportar incidentes por el canal definido.

## 9. Proyecto para el colaborador

### Resumen del proyecto

<Problema, usuarios, solución, estado actual. Enlazar brief y prototipo.>

### Arquitectura

<Capas, stack, servicios, integraciones, ADR.>

### Estado actual

- Etapa: __________
- Última release: __________
- Próximo hito: __________
- Riesgos: __________
- Pendientes conocidos: __________

### Contactos

- Cliente: __________
- PO/dueño: __________
- Referente técnico: __________

## 10. Cierre del onboarding

- [ ] Entorno local funcionando.
- [ ] Leyó SOP, brief, backlog, MER, ADR y prototipo.
- [ ] Primer PR integrado o primera tarea entregada.
- [ ] Entiende el flujo de ramas/PR/CI.
- [ ] Sabe a quién preguntar.
- [ ] Firmó/aceptó el acuerdo de confidencialidad.

**Evaluación del onboarding:** __________________________________  
**Ajustes a este SOP:** __________________________________________

---

## Offboarding

- [ ] Revocar accesos de GitHub, email, gestor, staging, servidor.
- [ ] Rotar secretos compartidos.
- [ ] Transferir tareas/HUs abiertas.
- [ ] Devolver equipos/documentos si corresponde.
- [ ] Eliminar datos del cliente de equipos personales.
- [ ] Registrar fecha y motivo.
- [ ] Actualizar matriz de accesos.
