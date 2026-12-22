# Relevamiento técnico — servidor, VMs, backups y seguridad

> **Uso interno.** Hacer en modo lectura. No modificar configuración durante el relevamiento.  
> No incluir contraseñas, llaves privadas ni tokens en este documento.  
> Sirve para decidir si un servidor puede alojar un proyecto, planificar migraciones y detectar riesgos.

**Servidor / host:** ___________________________________________  
**Proveedor / ubicación:** _____________________________________  
**Fecha:** __________ · **Responsable:** _________________________  
**Acceso usado (usuario, sin contraseña):** ____________________  
**Alcance:** ☐ Host Proxmox ☐ VM ☐ Servidor dedicado ☐ VPS ☐ Otro

---

## 1. Host

- Hostname: ___________________________________________________
- Sistema operativo / versión: _________________________________
- Proxmox / kernel (si aplica): _________________________________
- CPU: modelo, núcleos, hilos, virtualización: ___________________
- RAM total / usada / disponible: ______________________________
- Uptime / último reinicio: ____________________________________
- Zona horaria: _______________________________________________

## 2. Almacenamiento y salud

- Discos: modelo, tamaño, tipo (SSD/HDD), SMART: ______________
- RAID/ZFS/LVM: _______________________________________________
- Uso por pool/partición: ______________________________________
- Espacio libre / proyección de llenado: _______________________
- Riesgos: un solo disco, sin RAID, HDD viejo, etc.: ___________

## 3. Inventario de VMs/CT

| VMID | Nombre | Tipo | RAM | CPU | Disco | Estado | Onboot | Proyecto |
|---:|---|---|---:|---:|---:|---|---|---|
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |

- Recursos asignados vs. uso real: _____________________________
- Sobreasignación: ____________________________________________
- Naming y documentación: _____________________________________
- VMs que no deberían estar: ___________________________________

## 4. Red y proxy

- IPs públicas / privadas / IPv6: _____________________________
- Bridge / VLAN / NAT: ________________________________________
- Proxy inverso (NPM/Nginx/Traefik): __________________________
- Dominios y certificados: ____________________________________
- Puertos abiertos / expuestos a Internet: ____________________
- WebGUI de Proxmox: ¿expuesta? ¿restringida a LAN/VPN? _______
- Firewall del host / nube / router: ___________________________
- Cloudflare / WAF / DDoS: ____________________________________

## 5. Backups

- Job(s): nombre, horario, invitados incluidos: _______________
- Destino: local / disco dedicado / offsite: ___________________
- Frecuencia y retención: _____________________________________
- Copia fuera del servidor: ☐ Sí ☐ No
- Restauración probada (fecha/resultado): _____________________
- Tamaño actual / proyección de llenado: ______________________
- Riesgos: mismo disco, sin retención, sin offsite: ____________

## 6. Seguridad

- SSH: ☐ llaves ☐ contraseña ☐ root por contraseña
- 2FA en Proxmox / panels / GitHub / email: ___________________
- Firewall: ☐ activo ☐ reglas mínimas ☐ expuesto
- fail2ban / CrowdSec / ModSecurity: __________________________
- Actualizaciones del SO / PHP / Laravel / dependencias: _______
- Usuarios y privilegios: _____________________________________
- Secretos y credenciales: gestor / exposición: ________________
- Logs y monitoreo: ___________________________________________
- Alertas: ____________________________________________________
- Incidentes recientes: _______________________________________

## 7. Capacidad y rendimiento

- CPU / RAM / disco / red: ___________________________________
- Base de datos: versión, tamaño, rendimiento: _______________
- PHP-FPM / workers / caché: _________________________________
- Requisito del proyecto: “____ usuarios” (concurrentes/totales): ____
- Prueba de carga realizada: ☐ Sí ☐ No; resultado: __________
- Cuellos de botella: _________________________________________
- Plan de escalado: __________________________________________

## 8. Correo

- Proveedor: __________________________________________________
- Casillas: ___________________________________________________
- MX / SPF / DKIM / DMARC / PTR: _______________________________
- ¿NPM se está usando para correo? (debería ser No): ___________
- Entrega/spam: _______________________________________________
- Riesgo: _____________________________________________________

## 9. Dominio y DNS

- Dominios: __________________________________________________
- Titular: ___________________________________________________
- Registrador / vencimiento: _________________________________
- DNS / Cloudflare: ___________________________________________
- SSL: _______________________________________________________
- Riesgo: dominio a nombre del proveedor, vencimiento, etc.: ___

## 10. Riesgos y recomendaciones

| Riesgo | Severidad | Impacto | Mitigación | Responsable |
|---|---|---|---|---|
| | | | | |
| | | | | |

**Debe corregirse antes de sumar proyectos:**

- [ ] ...
- [ ] ...

**Puede esperar:**

- [ ] ...

## 11. Conclusión

- ¿Puede alojar el proyecto? ☐ Sí ☐ No ☐ Con condiciones
- Condiciones: ________________________________________________
- Recomendación de arquitectura: ______________________________
- Próximos pasos: _____________________________________________

## 12. Estado de cambios

- [ ] No se modificó nada (relevamiento read-only).
- [ ] Se autorizó y aplicó el cambio: __________________________
- [ ] Se probó restore.
- [ ] Se actualizó documentación.

**Firma del responsable:** ______________________ Fecha: __________
