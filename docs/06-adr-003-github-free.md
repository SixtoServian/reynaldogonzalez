# ADR-003 — GitHub Free y protección de `main`

**Fecha:** 2026-12-22  
**Estado:** Aceptada  
**Proyecto:** Campus de Vóley Reynaldo González / Club Independencia Star  
**Relacionado:** ADR-002, `docs/hus/HU-I01.md`, `docs/sop/README.md`

---

## Contexto

El repositorio `SixtoServian/reynaldogonzalez` es privado y está en una cuenta personal de GitHub. La pantalla de *branch protection* permite crear la regla, pero advierte que no se aplicará en un repositorio privado hasta contar con un plan pago u organización Team/Enterprise.

Se evaluó el costo de GitHub Pro/Team. La decisión del responsable del proyecto fue continuar con **GitHub Free** y no contratar un plan pago por ahora.

## Decisión

1. El repositorio queda en **GitHub Free**, privado, en la cuenta personal `SixtoServian`.
2. **No se activa branch protection** sobre `main`; no habrá bloqueo técnico para push directo, force-push ni borrado de la rama mientras no se contrate un plan pago.
3. El control se hace **por proceso**: los desarrolladores trabajan en ramas, abren pull request, esperan el CI y revisan antes de integrar. El responsable puede aceptar excepciones.
4. El CI de GitHub Actions sigue activo y corre en cada push y PR. Un CI rojo es visible, pero **no impide** que un push ya haya entrado a `main`.
5. Si en el futuro se necesita protección técnica (por exigencia del cliente, auditoría o más colaboradores), se revisará el pasaje a GitHub Pro para la cuenta personal o a una organización con GitHub Team.

## Consecuencias

### A favor

- No se agrega costo mensual de GitHub.
- El flujo de ramas, PR y CI sigue disponible.
- La decisión queda documentada y es reversible.

### Riesgos

- `serg2336` (o cualquier colaborador con Write) puede pushear directo a `main`, reescribir historia o borrar la rama si no respeta el proceso.
- El CI se ejecuta después del push; no actúa como puerta de entrada.
- La verificación de quién puede pushear por usuario/equipo no está disponible en este plan.

### Mitigación operativa

- Acuerdos explícitos de trabajo: ramas `feat/...`, PR, revisión y CI verde antes de integrar.
- No usar force-push ni borrar `main`.
- El `deploy` de producción se hace solo desde un commit revisado y probado; mientras no haya automatización de producción, el deploy es controlado.
- Revisar el plan si el equipo crece o si el cliente exige controles auditables.

## Nota

GitHub documenta *Protected branches* dentro de GitHub Pro para repositorios privados. Si en el futuro se decide pagar, la regla puede configurarse y el aviso de “no se aplica” debería desaparecer. Para este repo, con un solo colaborador adicional y un proceso acordado, se acepta el riesgo por ahora.
