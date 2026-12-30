# ADR-002 — Cloud Server inicial: 2 vCPU / 2 GB / 20 GB, Ubuntu 26.04 LTS y PostgreSQL

**Fecha:** 2026-12-22
**Estado:** servidor configurado y operativo; dominio con HTTPS; **app Laravel desplegada en producción; cuentas, contenido inicial, backups offsite y monitoreo pendientes**
**Proyecto:** Campus de Vóley Reynaldo González / Club Independencia Star
**Relacionado:** ADR-001 (infraestructura VM), `docs/sop/README.md`
**Dominio:** `reynaldogonzalez.com.ar` (A `@` → `201.32.138.220`; CNAME `www` → dominio; NS `ns3.hostmar.com` / `ns4.hostmar.com`). El correo no está incluido; si se pide, se cotiza aparte.

---

## Contexto

Se necesita una primera máquina de producción para el sitio del Campus/CIS mientras se mantiene el Proxmox casero para staging/CI. El proyecto es un Laravel 13 con PHP 8.5, panel de administración, base de datos relacional y medios externos (Instagram/Facebook/YouTube). El cliente pagará un servicio de alojamiento mensual; el costo del hardware/proveedor es interno.

El dueño decidió arrancar con un **Cloud Server de DonWeb de 2 vCPU, 2 GB RAM, 20 GB de disco y 1 TB de transferencia**, con Ubuntu Server y acceso root. Se evaluó primero el plan de 1 vCPU / 1 GB / 10 GB, pero se descartó como producción por ser demasiado justo para Laravel + PostgreSQL + PHP-FPM + Nginx + panel y por el riesgo de llenar el disco.

## Decisión

1. Contratar el **Cloud Server de DonWeb** de **2 vCPU / 2 GB RAM / 20 GB SSD/NVMe / 1 TB**, con **20 GB de copia de seguridad Standard** incluida y **acceso root/SSH**.
2. Instalar **Ubuntu Server 26.04 LTS** con la opción **“Instalación mínima en Ubuntu 26.04”** (Linux, sin Windows, sin panel ni stack preinstalado).
3. Base de datos: **PostgreSQL 18** (incluido en Ubuntu 26.04). No usar MySQL ni MariaDB en este proyecto.
4. Stack: **Nginx + PHP 8.5 (PHP-FPM) + PostgreSQL + Laravel 13**. Sin NPM, Docker ni Node en producción; los assets se compilan en CI/Proxmox casero. No elegir las opciones “Laravel en Ubuntu 22.04”, “LEMP”, “LAMP”, CloudPanel/Easypanel/cPanel/Ferozo ni “PostgreSQL en Ubuntu 22.04”: instalan paneles/MySQL o versiones que no queremos.
5. Usar el **Proxmox casero** para staging/CI/CD y builds. La producción va en el Cloud Server.
6. Usar el dominio **`reynaldogonzalez.com.ar`** ya comprado, apuntando su DNS a la IP del servidor. El dominio gratis de la promo de DonWeb solo aplica a determinadas extensiones (`.ONLINE`, `.SITE`, `.WEBSITE`, `.STORE`, `.UNO`), no a `.com.ar`; consultar si se puede reclamar para otro dominio/staging.
7. **Correo:** no se incluye configuración de casillas en este proyecto. Si el cliente lo pide más adelante, se cotiza y se desarrolla/configura aparte.
8. Cuando aparezca un segundo proyecto o el tráfico lo justifique, migrar a un **Proxmox dedicado** (64 GB RAM / 240 GB SSD) o a una VPS más grande. El Cloud Server puede quedar como staging, backup o servicio secundario.

## Justificación

- 2 vCPU / 2 GB es la configuración que DonWeb recomienda para Linux con aplicaciones web o paneles (1 vCPU / 1 GB es para Linux mínimo).
- 20 GB da un margen razonable para SO, PHP, PostgreSQL, Nginx, código, imágenes y logs; 10 GB era demasiado ajustado.
- El Cloud Server incluye root, SSH, IPv4 + IPv6, backups semanales, snapshots y RAID 1.
- PostgreSQL es la base elegida por el cliente; Laravel lo soporta con `pdo_pgsql`.
- Ubuntu 26.04 LTS es una LTS con soporte hasta 2031 y trae **PHP 8.5** y **PostgreSQL 18** de forma nativa; no requiere agregar un PPA para PHP 8.5.
- El build de assets no se hace en el VPS: se compila en CI/Proxmox casero y se despliega el artefacto.

## Consecuencias y riesgos

### A favor

- Mejor margen de RAM/CPU que el plan de 1 GB; sirve para arrancar con tráfico bajo y moderado.
- Control total del SO y posibilidad de instalar PHP 8.5, PostgreSQL 18 y Nginx.
- Separación de staging (casero) y producción (datacenter).
- Camino de crecimiento claro: ampliar recursos o migrar a dedicado.
- Dominio propio `.com.ar` para el cliente.

### Riesgos

- **Capacidad:** acordado (2026-12-23): **dos cuentas de administrador y hasta 1.000 visitantes por mes**, sin cuentas de visitante ni registro público; no son 1.000 usuarios concurrentes. El plan de 2 vCPU / 2 GB está holgado para ese volumen. Si el tráfico crece, subir a 4 vCPU / 8 GB o más y hacer prueba de carga.
- **Disco:** 20 GB es aceptable, pero no para almacenar videos; usar medios externos y controlar logs/backups.
- **Renovación:** verificar el precio promocional y el de renovación (la promo es 55% off).
- **Backups:** el backup semanal estándar no reemplaza un backup diario/offsite ni la prueba de restore.
- **Root:** la seguridad del sistema operativo queda a cargo del proyecto; hay que configurarla y monitorearla.
- **Dominio:** el dominio gratis de la promo no incluye `.com.ar`; usar el dominio comprado y confirmar con DonWeb si el gratis se puede usar aparte.

### Mitigación obligatoria

- Swap de 2 GB y monitoreo de memoria/OOM, disco y CPU.
- Ajustar PHP-FPM (`pm.max_children` bajo, por ejemplo 3–4) y PostgreSQL (`shared_buffers` moderado, pocas conexiones).
- Build de assets en CI/Proxmox; en producción solo `composer install --no-dev`, caches y Laravel optimizado.
- Nginx directo con Certbot/Let's Encrypt; no NPM, Docker, Node runtime ni Redis si no hace falta.
- Backups: agregar backup diario/offsite y probar restore.
- Seguridad: SSH con llaves, deshabilitar password, firewall, fail2ban/CrowdSec, actualizaciones, Cloudflare.
- DNS: si el dominio está en DonWeb, administrar en **Mis Servicios → Cloud & IaaS → Dominios y DNS**; si está en otro registrador, crear un registro A apuntando a la IP del servidor. Esperar propagación.
- Verificar el precio final y el plazo de 12 meses antes de pagar.

## Estado de ejecución (actualizado 2026-12-30)

- Hostname `vps-6818110-x`, IP `201.32.138.220`, SSH en puerto **5128**.
- Ubuntu 26.04.1 LTS, kernel 7.0.0-48; 2 GB nominales (1.6 GiB visibles), disco 26 GB, swap 2 GB.
- Nginx 1.28.3, PHP 8.5.4, PostgreSQL 18.7, Composer 2.9.5, Certbot 4.
- Base `campusvoley`, usuario `campusvoley`; credenciales en `/root/campusvoley-db.env` (600, fuera del repo).
- Root solo con llave; `PasswordAuthentication no`; `PermitRootLogin prohibit-password`. Usuario `deploy` creado con la misma llave.
- UFW activo: 5128, 80, 443; fail2ban activo; Postfix deshabilitado; puerto 25 cerrado.
- HTTPS con Let's Encrypt para `reynaldogonzalez.com.ar` y `www`; renovación automática; HSTS.
- Aplicación Laravel desplegada en `/var/www/reynaldogonzalez/public`; cuentas y contenido inicial pendientes.

## Pendiente

- [x] Confirmar compra del Cloud Server (2 vCPU / 2 GB / 20 GB) y elegir Ubuntu 26.04 LTS.
- [x] Configurar el dominio `reynaldogonzalez.com.ar` (A/CNAME/NS en DonWeb; DNS delegado a hostmar).
- [x] Configurar SSL con Let's Encrypt para el dominio y www.
- [x] Cargar la llave SSH pública en `/root/.ssh/authorized_keys`; autenticación por llave funcionando.
- [x] Sacar snapshot inicial antes de instalar.
- [x] Instalar y endurecer Ubuntu 26.04, PHP 8.5, PostgreSQL 18, Nginx.
- [x] Entorno de producción preparado: `.env`, permisos, storage y límites PHP.
- [x] Deploy de la aplicación Laravel a producción y CD de producción activo.
- [ ] Crear cuentas de administrador y cargar el contenido inicial de producción.
- [ ] Configurar backup diario/offsite y probar restore.
- [ ] Configurar monitoreo y alertas.
- [x] Capacidad definida: 2 administradores y hasta 1.000 visitantes por mes; sin 1.000 concurrentes.
- [ ] Planificar upgrade (RAM/CPU/disco) o migración a dedicado.
