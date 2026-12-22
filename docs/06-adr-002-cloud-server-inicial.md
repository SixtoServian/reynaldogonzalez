# ADR-002 — Cloud Server inicial: 1 vCPU / 1 GB / 10 GB, Ubuntu 24.04 LTS y PostgreSQL

**Fecha:** 2026-12-22  
**Estado:** Aceptado por el dueño del proyecto; pendiente de compra/configuración  
**Proyecto:** Campus de Vóley Reynaldo González / Club Independencia Star  
**Relacionado:** ADR-001 (infraestructura VM), `docs/sop/README.md`

---

## Contexto

Se necesita una primera máquina de producción para el sitio del Campus/CIS mientras se mantiene el Proxmox casero para staging/CI. El proyecto es un Laravel 13 con PHP 8.5, panel de administración, base de datos relacional y medios externos (Instagram/Facebook/YouTube). El cliente pagará un servicio de alojamiento mensual; el costo del hardware/proveedor es interno.

El dueño decidió arrancar con el **Cloud Server de DonWeb de 1 vCPU, 1 GB RAM y 10 GB de disco**, con posibilidad de ampliar CPU/RAM más adelante. La alternativa de un servidor dedicado con Proxmox se evaluará cuando exista un segundo proyecto.

## Decisión

1. Contratar el **Cloud Server de DonWeb** de 1 vCPU / 1 GB RAM / 10 GB NVMe, plan de 12 meses, **con acceso root y SSH**.
2. Instalar **Ubuntu Server 24.04 LTS** (Linux, sin Windows).
3. Base de datos: **PostgreSQL 16+**. No usar MySQL ni MariaDB en este proyecto.
4. Stack: **Nginx + PHP 8.5 (PHP-FPM) + PostgreSQL + Laravel 13**. Sin NPM, Docker ni Node en producción; los assets se compilan en CI/home.
5. Usar el **Proxmox casero** para staging/CI/CD y builds. La producción del club va en el Cloud Server.
6. Cuando aparezca un segundo proyecto o el tráfico lo justifique, migrar a un **Proxmox dedicado** (64 GB RAM / 240 GB SSD) o a una VPS más grande. El Cloud Server puede quedar como staging, backup o servicio secundario.

## Justificación

- El Cloud Server permite **root, SSH, IPv4 + IPv6, backups semanales, snapshots y RAID 1**; es una base razonable para empezar.
- El plan de 1 GB es el mínimo de DonWeb para Linux; DonWeb recomienda 2 vCPU / 2 GB para aplicaciones web. Se acepta como **piso de arranque** por decisión comercial, con riesgo conocido.
- PostgreSQL es la base elegida por el cliente. Laravel lo soporta con `pdo_pgsql`; no hay dependencia de MySQL.
- Ubuntu 24.04 LTS es estable y soportado; PHP 8.5 se instala desde repositorio externo (por ejemplo Sury).
- El trabajo de build no debe hacerse en la VPS de 1 GB: se compila en el Proxmox casero/CI y se despliega el artefacto.

## Consecuencias y riesgos

### A favor

- Costo inicial bajo (~$61.977 ARS por 12 meses, según captura; verificar renovación/impuestos).
- Control total del SO y posibilidad de instalar PHP 8.5 y PostgreSQL.
- Separación de staging (casero) y producción (datacenter).
- Camino de crecimiento claro: ampliar recursos o migrar a dedicado.

### Riesgos

- **Memoria:** 1 GB puede ser insuficiente para PHP-FPM + PostgreSQL + Nginx + sistema; riesgo de lentitud o OOM.
- **Disco:** 10 GB es ajustado para sistema, dependencias, DB, imágenes, logs y backups. No almacenar videos; usar medios externos.
- **Capacidad:** no es un plan para 1.000 usuarios concurrentes; si el requisito es concurrencia alta, subir a 4 vCPU / 8 GB o más y hacer prueba de carga.
- **Renovación:** el precio promocional puede cambiar al renovar.
- **Sin administración de servidor:** el root es del proyecto; hay que instalar, actualizar y proteger.

### Mitigación obligatoria

- Crear **swap** (2 GB) y monitorear `free`, `dmesg`/OOM, disco y PHP-FPM.
- Ajustar PHP-FPM (`pm.max_children` bajo, por ejemplo 3–4) y PostgreSQL (`shared_buffers` ~128 MB, `max_connections` bajo).
- Build de assets en CI/home; en producción solo `composer install --no-dev`, caches y Laravel optimizado.
- Nginx directo, no NPM; evitar Docker, Node runtime, Redis si no hace falta.
- Backups: el semanal del proveedor no es suficiente; agregar backup diario/offsite y probar restore.
- Seguridad: SSH con llaves, deshabilitar password, firewall, fail2ban/CrowdSec, actualizaciones, Cloudflare.
- Configurar el dominio del cliente: A record a la IP; si está en DonWeb, gestionar DNS desde Mis Servicios → Cloud & IaaS → Dominios y DNS.
- Revisar el dominio gratis de la promo: solo `.ONLINE`, `.SITE`, `.WEBSITE`, `.STORE` o `.UNO`, por un año; no `.com.ar`/`.com`.

## Pendiente

- [ ] Confirmar compra del Cloud Server y sistema operativo Ubuntu 24.04.
- [ ] Configurar el dominio existente o el dominio gratis.
- [ ] Instalar y endurecer Ubuntu, PHP 8.5, PostgreSQL, Nginx.
- [ ] Conectar CI/CD y deploy de staging/producción.
- [ ] Definir si “1.000 usuarios” son concurrentes o totales y medir.
- [ ] Planificar upgrade (RAM/CPU/disco) o migración a dedicado.
