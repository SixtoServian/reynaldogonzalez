# Auditoría — Proxmox casero (`pcpx`)

**Fecha:** 2026-12-22  
**Acceso:** usuario `monitor` (sudo), **solo lectura**. No se modificó nada.  
**Objetivo:** entender cómo está administrado el servidor casero antes de decidir la infraestructura de producción.

---

## 1. Host

- **Hostname:** `pcpx`
- **Proxmox:** 9.3.1 · kernel 7.0.14-34-pve
- **CPU:** Intel Core i5-3330 @ 3.00 GHz, 4 núcleos / 4 hilos (VT-x)
- **RAM:** 15 GiB (≈4,4 GiB usados, 10 GiB disponibles)
- **SSD sistema:** 111,8 GB ADATA SU650 (`sda`), SMART OK
- **Disco backups:** 465,8 GB Samsung HD502HJ (`sdb`), mecánico, SMART OK
- **Red:** `vmbr0` 192.168.0.100/24; un solo IPv4 público vía NAT
- **Uptime:** ~2 h al momento de la revisión (reinicio reciente)
- **Cluster:** nodo único; no hay HA

## 2. Inventario

| VMID | Nombre | Tipo | RAM | Disco | Estado |
|---:|---|---|---:|---:|---|
| 111 | VM-111-AdoptApp | VM | 2 GB | 23 GB | running |
| 112 | VM-112-SIGOnexo | VM | 2 GB | 20 GB | running |
| 113 | VM-113-ItalFiat | VM | 2 GB | 10 GB | running |
| 114 | VM-114-CISfor | VM | 2 GB | 20 GB | running |
| 101 | ct-101-npm | CT | 1 GB | 8 GB | running |

- Todas con `onboot: 1`.
- **NPM (Nginx Proxy Manager)** corre en el CT 101; es el proxy inverso del host.
- La VM 114 es la que ya usábamos para los prototipos del club.
- Recursos asignados: 4×2 GB + 1 GB = 9 GB de RAM; uso real 4,4 GB. Hay margen de RAM, no así de almacenamiento.

## 3. Almacenamiento

- `local-lvm` (thin): **48,9 GB**, usado **64,2 %**, libres **≈18,3 GB**.
- `local` (`/var/lib/vz`): 38,4 GB, usado 38,1 %.
- `backup-hdd` (`/mnt/backup-hdd`, `/dev/sdb`): 479,6 GB, usado **61,7 %**, libres **≈159 GB**.
- Los discos virtuales suman 81 GB nominales, pero con thin provision se usan ~31 GB.
- **Riesgo:** un solo SSD de sistema y un solo disco de backup; no hay RAID ni redundancia.

## 4. Backups

- Job: `backup-e6c3958d-8d1e`, **todos** los invitados (`all=1`), compresión `zstd`, modo `snapshot`, **2 veces por día** (02:30 y 22:30), destino `backup-hdd`.
- **125 archivos de backup** al 2026-12-22: 100 de VMs (QEMU) + 25 del contenedor NPM.
- Fechas: 2026-12-08 a 2026-12-21, normalmente 10 backups por día (5 invitados × 2).
- **No se observa política de retención** configurada en el job.
- **No hay copia fuera del servidor**; el backup está en el mismo host.
- **No hay evidencia de restauración probada.**
- Con 159 GB libres y ~22,6 GB/día de backups, el disco se llenaría en **≈7 días** al ritmo actual.

## 5. Red y proxy

- NPM en CT 101 (192.168.0.101) maneja 80/443.
- Firewall de Proxmox activo; reglas de host permiten:
  - 22 desde Internet (SSH externo vía NAT: puerto 22100 → 22)
  - 80/443 (para NPM)
  - 8006 y 22 solo desde LAN
- **La WebGUI de Proxmox (8006) no respondió desde Internet** en la prueba; está restringida a LAN.
- No pude confirmar si hay Cloudflare delante; si no está, conviene ponerlo para WAF/DDoS.
- El host está detrás de NAT; cualquier DDoS afecta el enlace doméstico.

## 6. Seguridad

- SSH: `PermitRootLogin yes` y `PasswordAuthentication yes`.
- `monitor` está en el grupo `sudo`.
- **CrowdSec activo**, con colecciones `linux`, `sshd`, `postfix`, `whitelist-good-actors`; sin decisiones activas al momento.
- `fail2ban` y `ufw` inactivos; el firewall de Proxmox está activo.
- No pude verificar 2FA en Proxmox ni política de contraseñas.
- La WebGUI no está expuesta a Internet (bien), pero SSH sí, con autenticación por contraseña.

## 7. Lo bueno

- Proxmox actualizado, kernel reciente, LVM thin y separación por VM.
- Backups automáticos dos veces al día de todos los invitados, con compresión.
- SMART de ambos discos OK.
- Firewall de Proxmox activo y WebGUI restringida a LAN.
- CrowdSec con colección de SSH.
- NPM ya funcionando como proxy inverso para varios proyectos.
- Todo con `onboot`, y los proyectos están en VMs separadas.

## 8. Riesgos principales

1. **Backups sin retención y sin copia externa.** El HDD de backup se llena en ~7 días. Si el servidor se pierde, se pierden backups y producción.
2. **SSH con contraseña y root habilitado**, expuesto por NAT. CrowdSec ayuda, pero no reemplaza llaves + deshabilitar password/root.
3. **Un solo disco de sistema y un HDD de backup viejo.** No hay RAID ni redundancia; el Samsung HD502HJ tiene muchos años.
4. **Servidor doméstico.** Luz, internet, router y una sola máquina; no hay HA ni SLA.
5. **Sin Cloudflare/WAF confirmado.** Un DDoS puede afectar a todos los proyectos.
6. **Thin pool con 18 GB libres.** Agregar más VMs sin planificar almacenamiento puede llenarlo.
7. **Sin restauración probada.** Un backup que nunca se restauró no es un backup verificado.
8. **Sin 2FA confirmado / contraseñas compartidas.** Buen momento para rotar y pasar a llaves.

## 9. Recomendaciones

### Inmediatas (antes de sumar proyectos)

- Configurar retención de backups (por ejemplo `keep-daily=7`, `keep-weekly=4`, `keep-monthly=2`) y **copia offsite** (otro disco/equipo o destino externo).
- Probar una restauración real de una VM y del CT.
- Rotar la contraseña de `monitor` (fue compartida en el chat) y pasar a **SSH con llaves**; deshabilitar `PasswordAuthentication` y `PermitRootLogin` por contraseña.
- Evaluar 2FA en Proxmox.
- Monitorear SMART/temperatura del HDD y capacidad; configurar alertas.
- Revisar por qué el 18, 19 y 20 de diciembre hubo 5 backups/día en vez de 10.
- Si no se usa NFS/rpcbind, deshabilitarlo.

### Estratégicas

- **Servidor casero:** dejarlo para **staging, laboratorio y backups**. No es la mejor base para sitios de clientes que esperan disponibilidad.
- **Producción:** usar el servidor dedicado de DonWeb (o una VPS) con VM por cliente, NPM/reverse proxy, Cloudflare y backups externos.
- Si se centralizan todos los proyectos en el dedicado: planificar **por VM**, nombre, recursos, IP/reverse proxy, backups y monitoreo.
- El club debería tener su **VM propia** en el dedicado; el contrato debe decir que está en infraestructura del desarrollador, no prometer servidor físico exclusivo.
- No usar el abono del club para financiar toda la infraestructura de otros proyectos; repartir costos.
- Documentar el inventario, los dominios, el esquema de puertos y los responsables.

## 10. Sobre el dedicado que estás mirando

- 64 GB RAM y 240 GB SSD: alcanza para las VMs actuales y algunos proyectos más, pero **el disco es uno solo**.
- **No poner backups solo en el mismo disco.** Necesitás destino externo o un segundo disco, y probar restauración.
- 500 Mbit/s simétrico y tráfico ilimitado son buenos, pero **no reemplazan Cloudflare/anti-DDoS**.
- El servidor casero podría quedar como destino de backup offsite; es una buena combinación.
- Confirmar SLA, garantía de hardware, IPs adicionales y qué pasa si falla el disco.

## 11. Estado de cambios

- **No se modificó ninguna configuración, VM, backup ni firewall.**
- La revisión fue de solo lectura con el usuario `monitor`.
- Queda pendiente el acceso al servidor central/dedicado para repetir el inventario y planificar la migración.
