# ADR-<NNN> — <Título de la decisión>

**Fecha:** __________  
**Estado:** Propuesto / Aceptado / Reemplazado / Deprecado  
**Autor:** __________  
**Aprobado por:** __________  
**Proyecto:** __________  
**Revisión:** __________

---

## Contexto

<Qué problema o restricción motiva la decisión. Incluir alternativas consideradas, restricciones del cliente, costos y riesgos. Sin contexto, el ADR no sirve.>

## Decisión

<Qué se decidió, en una o dos frases claras.>

## Alternativas consideradas

| Alternativa | Pros | Contras | Motivo de descarte |
|---|---|---|---|
| <A> | | | |
| <B> | | | |
| <C> | | | |

## Consecuencias

### Positivas

- <...>

### Negativas / costos

- <...>

### Riesgos y mitigación

| Riesgo | Impacto | Mitigación |
|---|---|---|
| | | |

## Implicancias

- **Infraestructura:** <...>
- **Código:** <...>
- **Datos:** <...>
- **Seguridad:** <...>
- **Operación/mantenimiento:** <...>
- **Costo:** <...>
- **Documentación/HUs afectadas:** <...>

## Decisión relacionada

- <ADR anterior, SOW, MER, HU, issue>

## Cuándo revisar

<Fecha o condición que obliga a revisar esta decisión.>

---

### Cuándo escribir un ADR

Escribir un ADR cuando la decisión:

- Es difícil de revertir.
- Afecta arquitectura, datos, seguridad, infraestructura o un proveedor.
- Cambia el stack, versiones, hosting, backup o autenticación.
- Introduce una dependencia externa o un costo recurrente.
- Se aparta de este SOP.
- Necesita quedar justificada para futuros colaboradores.

Ejemplos: Laravel/PHP/DB; elección de NPM; 2FA; proveedor de correo; estrategia de backups; almacenamiento de imágenes; sistema de colas; login; modelo de permisos; proveedor de hosting; política de retención.

**Regla:** un ADR es una página, no un ensayo. Si necesita más de una página, dividirlo por decisión.
