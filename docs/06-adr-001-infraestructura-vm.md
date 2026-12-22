# ADR-001 — Infraestructura: VM con control total del SO

**Fecha:** 2026-12-21  
**Estado:** aceptada por el desarrollador · pendiente de confirmar si producción va en Proxmox o en una VPS

## Contexto

El sitio es una aplicación Laravel 13 (campus + sección del Club Independencia Star) con panel
administrativo, base de datos, permisos, auditoría, backups y seguridad. El cliente quiere
tener dominio propio y el desarrollador quiere mantener el servicio.

Se evaluó el **Plan Emprendedor de DonWeb** (hosting compartido). Es una opción económica, pero
no es una VM: no da root, no permite instalar `fail2ban` ni configurar el servidor a nivel
sistema, y los recursos de CPU/RAM son compartidos. Eso no cumple con el requisito de control
total del sistema operativo.

> **Nota (2026-12-22):** para el arranque del proyecto Campus/CIS se eligió un Cloud Server de DonWeb; ver [ADR-002](06-adr-002-cloud-server-inicial.md).

## Decisión

- **Descartar el hosting compartido para la aplicación.**
- Usar una **VM con control total del SO** (root) para producción.
- Usar una **VM en el Proxmox propio** para desarrollo/staging.
- Para producción, la opción recomendada es una **VPS en la nube** (también es una VM con root),
  por disponibilidad, red y mitigación de DDoS del proveedor. El Proxmox doméstico queda como
  alternativa de bajo costo, con la advertencia de que no garantiza uptime ni absorbe DDoS.

## Consecuencias

### A favor

- Root: se instala y configura lo que el proyecto necesite (PHP 8.5, PostgreSQL, nginx,
  Redis, queue worker, fail2ban, UFW, Certbot, etc.).
- Control de versiones de PHP, base de datos, PHP-FPM, límites de subida y caché.
- Posibilidad de staging real, CI/CD por SSH, backups propios y restauración probada.
- Se puede aplicar `fail2ban`, firewall, hardening de SSH y monitoreo.
- La seguridad deja de depender de las opciones limitadas de un panel compartido.

### Costos y responsabilidades

- La VM no elimina el riesgo de DDoS por sí sola: hay que poner **Cloudflare (WAF/proxy)** delante
  y elegir un proveedor con mitigación. Un servidor doméstico no resiste un ataque grande.
- Hay que administrar el sistema operativo: actualizaciones, backups, logs, monitoreo y
  respuesta a incidentes. Eso entra en el abono de mantenimiento.
- Si producción va en una VPS, el costo del VPS se paga aparte o se incluye en el abono.
- El dominio debe quedar a nombre del cliente; DNS y SSL a cargo del mantenimiento.

## Pendiente

1. Confirmar si producción va en **Proxmox propio** o en una **VPS en la nube**.
2. Si es VPS: proveedor, plan, ubicación, costo y quién paga.
3. Dominio definitivo y quién lo registra.
4. Definir si el abono incluye el costo de la VPS o si el cliente la paga directamente.

## Relacionado

- `docs/04-backlog-hus.md` → HU-I02 (hosting) y HU-I03 (seguridad/DDoS)
- `docs/03-entrevista-presupuesto.md` → mantenimiento mensual

---

## Alternativa evaluada: servidor dedicado con Proxmox (2026-12-21)

Configuración vista: Intel Core i7 6.ª/7.ª generación, **64 GB RAM**, **240 GB SSD**
(1 disco, sin RAID informado), **500 Mbit/s simétrico** con transferencia ilimitada,
**1 IPv4 pública**, sin panel de control, con **Proxmox Virtualization Server** como SO.

**Costos de la captura:** ARS 142.311/mes + ARS 29.999 de setup (primer mes ARS 172.310).
Incluye un add-on (reboot remoto, ARS 7.609/mes). Opcionales: servicio administrado
ARS 20.291/mes, IPv6 /123 ARS 10.145/mes, cPanel ARS 44.878/mes.

### Lectura

- **A favor:** control total del hardware y del SO, varias VM con Proxmox, recursos
  holgados de RAM, buen ancho de banda, transferencia ilimitada (sujeta a uso razonable),
  y la posibilidad de amortizarlo entre varios proyectos/clientes. Es un paso lógico si
  el objetivo es montar una pequeña infraestructura de hosting propia.
- **En contra:** un solo disco y un solo equipo (sin redundancia); 240 GB pueden quedar
  chicos para varias VM + backups; CPU de 6.ª/7.ª generación; un solo IPv4 (para varios
  dominios hay que usar reverse proxy o pedir más IPs); sin panel de control (se administra
  todo por Proxmox/SSH); el DDoS no está garantizado por "tráfico ilimitado" (hace falta
  Cloudflare y/o mitigación del proveedor); y la responsabilidad de operar el servidor
  pasa a ser del desarrollador.
- **Para el proyecto del club solo:** es sobredimensionado. Una VM chica (o una VPS) alcanza.
- **Para varios clientes/proyectos:** puede ser más conveniente que varias VPS, siempre que
  se planifiquen backups externos, monitoreo, IPs/reverse proxy, firewall y SLA.

### Recomendación

No comprarlo **solo** para el club ni antes de cerrar el SOW y el primer pago. Si ya hay
2–3 proyectos/clientes que lo justifiquen, es una buena base multi-VM; en ese caso definir
la parte del costo que paga cada cliente y no hacer que el club financie infraestructura
de otros.
