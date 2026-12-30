# Manual de usuario

## Panel de administración

**Campus de Vóley Reynaldo González**  
**Club Independencia Star**

**Versión:** 1.0  
**Fecha:** diciembre de 2026

---

## 1. Para qué sirve este manual

Este manual explica cómo usar el panel de administración del sitio del Campus de Vóley Reynaldo González y del Club Independencia Star.

El sitio tiene tres partes:

- El **campus**, con la información general, actividades, eventos, publicidades y contacto.
- El **Club Independencia Star (CIS)**, con agenda, actualidad, equipos, estadísticas y datos para inscribirse.
- El **panel de administración**, donde se cargan y editan todos esos contenidos.

El panel está pensado para que las dos personas administradoras del campus puedan operar el sitio sin tocar código ni pedir un deploy.

### Alcance de esta versión

Esta versión incluye:

- Dos cuentas de administrador.
- Contenido editable de campus y CIS.
- Estadísticas por equipo.
- Publicidades laterales.
- Auditoría de cambios.
- Sitio público en español, con horarios de Argentina.

Esta versión **no** incluye:

- Registro público de visitantes.
- Cuentas de jugadores, familias o socios.
- Formulario público de inscripción al club.
- Formulario público de preinscripción a cursos.
- Pagos en línea.
- Comentarios o mensajería interna.
- Recuperación automática de contraseña por correo.
- Doble factor de autenticación (2FA).
- Administración de usuarios desde el panel.

La inscripción al club sigue siendo **presencial**. El menú “Inscribirme” del CIS lleva a la información de contacto y a las observaciones para coordinar la entrevista.

---

## 2. Acceso al panel

### Dirección

El sitio público está en:

```text
https://reynaldogonzalez.com.ar
```

El panel de administración está en:

```text
https://reynaldogonzalez.com.ar/logincampus
```

La dirección del panel no está publicada en el menú del sitio. Guardala en favoritos y no la compartas con personas que no deban administrar el sitio.

### Cuentas

Vas a recibir **dos cuentas de administrador**. Las dos tienen los mismos permisos de contenido.

- Administradora o administrador principal.
- Administradora o administrador designado.

El equipo técnico crea las cuentas y entrega las contraseñas iniciales por un canal seguro. No hay registro público para crear cuentas nuevas.

### Primer ingreso

1. Abrí `https://reynaldogonzalez.com.ar/logincampus`.
2. Ingresá tu correo y la contraseña inicial.
3. El sistema te va a pedir que cambies la contraseña antes de continuar.

Usá una contraseña larga, única y difícil de adivinar. No uses la misma contraseña que en otras cuentas.

### Si olvidaste la contraseña

No hay recuperación automática por correo. Tenés que pedirle al equipo técnico que restablezca tu contraseña.

- El equipo técnico puede generar una contraseña temporal.
- Al ingresar con esa contraseña, el sistema va a pedir cambiarla.
- No envíes tu contraseña por WhatsApp ni por correo.

### Cierre de sesión

Cuando termines de trabajar, usá **Salir** en el menú del panel. Es especialmente importante si usás una computadora compartida.

---

## 3. El panel de administración

Al entrar vas a ver el **Panel**, con accesos directos a las secciones.

El menú superior permite ir a:

- **Actividades**
- **Eventos**
- **Equipos**
- **Jugadores**
- **Partidos**
- **Campeonatos**
- **Actualidad**
- **Publicidades**
- **Hero**
- **Contacto**
- **Redes**
- **Auditoría**
- **Ver sitio**
- **Contraseña**
- **Salir**

Cada sección tiene una lista de contenidos y botones para crear o editar.

### Cómo funcionan las altas, ediciones y bajas

- **Crear**: completa el formulario y guardá.
- **Editar**: cambia los datos y guardá.
- **Dar de baja**: el contenido deja de mostrarse en el sitio público, pero no se borra de la base.
- **Reactivar**: si el contenido estaba dado de baja, puede volver a mostrarse.
- No hay botones de borrado definitivo para el contenido principal.

Los cambios se publican cuando guardás. No hay un paso separado de “publicar” para la mayoría de las secciones; en Actualidad sí existe el estado **Publicada / Oculta**.

Los datos de cada formulario se validan antes de guardar. Si falta un dato obligatorio o una URL no es válida, el panel muestra el error.

---

## 4. Campus

### 4.1 Actividades

La sección **Actividades** administra las actividades y los cursos del campus.

Campos principales:

- **Título**
- **Descripción**
- **Imagen**: URL externa. No se sube la imagen al servidor.
- **Tipo**: Actividad o Curso.
- **Fecha de inicio**: para cursos.
- **Horario**
- **Lugar**
- **Cupo**
- **Precio**
- **Inscripción abierta**
- **Activa**
- **Orden**
- **Destacada en la home**
- **Orden en la home**: de 1 a 4.

La home del campus muestra hasta **cuatro actividades destacadas activas**. No se pueden destacar más de cuatro; el panel impide guardar una quinta.

En la home, una actividad normal se muestra como “Ver más” y lleva a la página de Actividades. Un curso con inscripción abierta muestra “Anotarme” y lleva al contacto; un curso sin inscripción abierta muestra “Consultar”.

La página pública `/actividades` lista todas las actividades activas y muestra imagen, título, tipo, fecha si corresponde y estado de la inscripción.

**Imagen:** usá una URL pública de Instagram, Facebook, YouTube o de tu sitio de imágenes. No se puede usar un archivo local para actividades.

**Dar de baja:** desmarcá “Activa”. El contenido sigue guardado y se puede reactivar.

### 4.2 Eventos

La sección **Eventos** administra los eventos del campus.

Campos:

- **Título**
- **Descripción**
- **Imagen**: URL externa.
- **Fecha y hora**
- **Lugar**
- **Activo**
- **Orden**

Los eventos activos y próximos se muestran en la home. La página `/eventos` lista todos los eventos activos; los que ya pasaron se marcan como **Finalizado**.

Un evento dado de baja deja de mostrarse, pero no se borra.

### 4.3 Publicidades

La sección **Publicidades** administra los banners laterales del campus y del CIS.

Campos:

- **Imagen**: se sube al servidor.
- **Enlace**: opcional.
- **Inicio de vigencia**
- **Fin de vigencia**
- **Activo**
- **Orden**

La publicidad se muestra cuando está activa y dentro de las fechas de vigencia. La imagen es obligatoria.

Son los mismos banners para la home del campus y para las secciones del CIS.

### 4.4 Hero del campus y del CIS

La sección **Hero** permite administrar las imágenes principales.

Campus:

- Logo del campus.
- Fondo del hero del campus.

CIS:

- Logo del CIS.
- Escudo del CIS.
- Fondo del hero del CIS.

Las imágenes se suben al servidor y se convierten a WebP.

Recomendaciones:

- Fondo: 2400 × 1600 px, hasta 5 MB.
- Logos y escudo: 800 × 800 px, hasta 2 MB.
- Formatos admitidos: JPG, PNG y WebP.

### 4.5 Contacto

La sección **Contacto** administra los datos compartidos por el campus y el CIS.

Campos:

- **Nombre del dueño**
- **Correo electrónico**
- **Teléfono**
- **WhatsApp**
- **Dirección**
- **Horario de atención**
- **Observaciones para la inscripción**
- **Foto del dueño**
- **Logo de contacto**
- **CV en PDF**

La sección **Unirse al club** del CIS muestra WhatsApp, teléfono, dirección, horario y las observaciones. La sección **Contacto** muestra correo, dirección, horario y redes.

La foto del dueño y el logo se suben al servidor. El CV solo admite PDF de hasta 10 MB.

Las observaciones son el lugar indicado para aclarar, por ejemplo, que la inscripción es presencial o qué documentación hay que llevar.

**Importante:** la foto del dueño y el CV son públicos. Asegurate de contar con autorización antes de subirlos.

### 4.6 Redes sociales

La sección **Redes** administra los enlaces a Facebook, Instagram, YouTube, WhatsApp u otras redes.

Campos:

- **Plataforma**
- **Texto visible**
- **URL**
- **Orden**
- **Activa**

Las redes activas se muestran en el pie del sitio y en la sección de contacto del CIS.

---

## 5. Club Independencia Star

### 5.1 Equipos

La sección **Equipos** administra las categorías del club.

Campos:

- **Nombre**
- **Foto**: URL externa.
- **Activo**
- **Orden**

Los equipos activos se muestran en la home del CIS y son la base de la Agenda y de las Estadísticas. El mismo equipo se usa en todas las secciones; no se duplica.

El orden define en qué posición aparece. Un equipo dado de baja deja de mostrarse y deja de ser enlazado desde Estadísticas, pero conserva su historial.

### 5.2 Jugadores

La sección **Jugadores** administra los datos básicos de las personas.

Campos:

- **Nombre**
- **Mostrar nombre públicamente**

El nombre solo se publica si “Mostrar nombre públicamente” está marcado. Si no tiene autorización, dejalo desmarcado.

Los jugadores no tienen foto en esta versión.

### 5.3 Jugadores por equipo

Desde **Equipos → Jugadores** se asigna un jugador a un equipo.

Datos de la membresía:

- **Jugador**
- **Dorsal**
- **Posición**
- **Orden**
- **Membresía activa**

Un mismo jugador no puede asignarse dos veces al mismo equipo. Un jugador puede pertenecer a más de un equipo.

Dar de baja una membresía no borra al jugador ni su historial. La página pública solo muestra las membresías activas y los jugadores cuyo nombre esté autorizado.

### 5.4 Partidos

La sección **Partidos** administra la Agenda y los resultados del club.

Campos:

- **Equipo**
- **Torneo**: opcional. Si no se elige torneo, el partido se considera amistoso.
- **Rival**
- **Fecha y hora**
- **Lugar**
- **Estado**: Programado, Jugado o Cancelado.
- **Resultado**: Ganado o Perdido.
- **Observaciones**

Reglas:

- Si el estado es **Jugado**, el resultado es obligatorio.
- Si el estado es **Programado**, el resultado se guarda vacío.
- La Agenda muestra los partidos programados cuya fecha es futura.
- Las Estadísticas usan los partidos **Jugados** con resultado cargado.
- No se registran puntajes por set ni condición de local/visitante.

Si un partido se marca como **Cancelado**, deja de aparecer en Agenda y Estadísticas, pero conserva sus datos. Si se reactiva, vuelve a su estado anterior según corresponda.

### 5.5 Campeonatos

La sección **Campeonatos** administra los torneos actuales e históricos.

Campos:

- **Nombre**
- **Año / temporada**
- **Descripción**
- **Orden**
- **Campeonato vigente**
- **Equipos participantes**
- **Posición final de cada equipo**

Un campeonato vigente aparece en las páginas de estadísticas de los equipos participantes. Si la posición final todavía no está definida, se muestra como “En curso”.

Un campeonato histórico conserva su año, equipos y posiciones para el historial. Si dejás de marcar “Campeonato vigente”, pasa al historial.

### 5.6 Actualidad

La sección **Actualidad** administra las publicaciones y novedades del club.

Campos:

- **Título**
- **Texto / resumen**
- **Tipo / red**: Instagram, Facebook o YouTube.
- **URL original**
- **URL de embed**: opcional.
- **Fecha de publicación**
- **Publicada**

La home del CIS muestra las tres publicaciones más recientes. La página pública `/club/actualidad` las lista de **12 en 12**, con paginación.

No se guardan fotos ni videos en el servidor. La tarjeta pública abre la publicación original en la red social. El campo de embed se guarda como referencia, pero en esta versión no reemplaza al enlace original.

Despublicar una publicación la oculta sin eliminarla. El panel tampoco permite borrar definitivamente.

---

## 6. Cómo se ve el sitio público

### Campus

| Sección | dirección |
|---|---|
| Inicio | `/` |
| Actividades | `/actividades` |
| Eventos | `/eventos` |
| Acceso al panel | `/logincampus` |

El menú del campus muestra: **Inicio, Actividades, Eventos y Contacto**.

El acceso al Club Independencia Star está en la home y en el pie del sitio.

### Club Independencia Star

| Sección | dirección |
|---|---|
| Inicio del CIS | `/club` |
| Actualidad | `/club/actualidad` |
| Estadísticas por equipo | `/club/estadisticas/{equipo}` |

El menú del CIS muestra: **Campus, Inicio, Agenda, Actualidad, Equipos, Estadísticas, Inscribirme y Contacto**.

“Agenda”, “Equipos”, “Estadísticas”, “Inscribirme” y “Contacto” llevan a las secciones de la home del CIS. “Actualidad” lleva a su página paginada.

Las estadísticas de un equipo se abren desde el nombre del equipo en la tabla de Estadísticas del CIS.

No hay formularios públicos de inscripción ni de preinscripción a cursos.

---

## 7. Imágenes y archivos

### Imágenes que se suben al servidor

- Logo y fondo del hero del campus.
- Logo, escudo y fondo del hero del CIS.
- Foto del dueño.
- Logo de contacto.
- Banners de publicidad.

Formatos: JPG, PNG o WebP. Las imágenes se re-encoden a WebP.

Límites:

| Uso | Tamaño máximo | Dimensión máxima recomendada |
|---|---:|---:|
| Fondo del hero | 5 MB | 2400 px |
| Logo o escudo | 2 MB | 1600 px |
| Foto de contacto | 2 MB | 1800 px |
| Banner de publicidad | 2 MB | 1600 px |
| CV | 10 MB | PDF |

### Imágenes que se enlazan

- Actividades.
- Eventos.
- Equipos.
- Publicaciones de Actualidad.

Se cargan como URL y no se guardan en el servidor. Usá enlaces públicos y estables. Si la red social exige iniciar sesión para ver la imagen, la imagen puede no aparecer en el sitio.

No hay fotos de jugadores en esta versión.

---

## 8. Relación entre las secciones

Los datos están relacionados para no duplicarse:

- Un **equipo** se usa en la home del CIS, la Agenda y las Estadísticas.
- Un **partido jugado** alimenta los totales de ganados y perdidos del equipo.
- Un **campeonato** se asocia a uno o más equipos y guarda la posición final de cada uno.
- Un **jugador** puede estar en varios equipos mediante membresías.
- Las **observaciones de contacto** se muestran en “Unirse al club”.
- Los **datos de contacto** son compartidos por campus y CIS.
- Los **banners** son los mismos para el campus y el CIS.

---

## 9. Auditoría

La sección **Auditoría** muestra el registro de cambios del panel.

Se registran, entre otros:

- Altas y ediciones de contenido.
- Publicación y despublicación.
- Bajas lógicas y reactivaciones.
- Carga de archivos.
- Cambios de estado de partidos.
- Cambios de campeonatos, jugadores y membresías.

Cada registro muestra:

- Fecha y hora.
- Administrador que hizo el cambio.
- Acción.
- Entidad afectada.
- Campos modificados, con valor anterior y nuevo.
- IP del administrador.

La auditoría es **solo lectura**. No se puede editar ni eliminar desde el panel.

No guarda contraseñas, tokens ni hashes. No registra los cambios de contraseña. Tampoco es retroactiva: empieza a registrar cambios a partir del momento en que se activó la auditoría.

---

## 10. Operación diaria recomendada

Antes de guardar un cambio, revisá:

- Que el título sea claro y no tenga errores de ortografía.
- Que las fechas y horarios sean correctos.
- Que la imagen o URL esté disponible.
- Que el contenido esté activo si debe mostrarse.
- Que los equipos, jugadores y campeonatos estén asociados correctamente.
- Que no estés publicando nombres o imágenes de menores sin autorización.
- Que no estés subiendo datos personales innecesarios.

Después de guardar:

1. Entrá a **Ver sitio**.
2. Verificá la sección pública correspondiente.
3. Si algo no aparece, revisá que el contenido esté activo/publicado y que las fechas sean correctas.

### Buenas prácticas de seguridad

- No compartas tu contraseña.
- Cerrá sesión en equipos compartidos.
- Si una persona deja de administrar el sitio, pedí al equipo técnico que desactive su cuenta.
- Usá el panel solo desde dispositivos confiables.
- Si sospechás un acceso indebido, avisá al equipo técnico.

---

## 11. Problemas frecuentes

**No puedo ingresar.**
Revisá el correo y la contraseña. Si el problema continúa, puede que la cuenta esté inactiva o que la contraseña se haya olvidado. El equipo técnico puede restablecerla.

**No veo un contenido en el sitio.**
Revisá que esté activo/publicado. En eventos, partidos y publicidades, revisá también las fechas. En jugadores, revisá que la membresía esté activa y que el nombre esté autorizado.

**Un partido no aparece en la Agenda.**
La Agenda solo muestra partidos con estado **Programado** y fecha futura.

**Las estadísticas del equipo no cambian.**
Solo suman los partidos con estado **Jugado** y resultado informado.

**Una imagen no se ve.**
Si es una URL externa, verificá que el enlace sea público y que no haya sido eliminado o vuelto privado. Si es una imagen subida, revisá que el archivo se haya guardado correctamente.

**Un jugador no aparece en la página del equipo.**
Verificá que la membresía esté activa y que “Mostrar nombre públicamente” esté marcado. Los nombres sin autorización no se publican.

**Un banner no aparece.**
Verificá que esté activo, que la fecha esté dentro de la vigencia y que tenga imagen.

**No recuerdo la contraseña.**
No hay recuperación automática. Pedile al equipo técnico que la restablezca.

---

## 12. Tareas que no se hacen desde el panel

Las siguientes tareas las realiza el equipo técnico:

- Crear, desactivar o reactivar cuentas de administrador.
- Restablecer contraseñas de otros administradores.
- Gestionar backups y restauraciones.
- Gestionar el servidor, el certificado HTTPS y el DNS.
- Publicar cambios de código o actualizaciones del sitio.
- Configurar el correo del dominio.

El panel no permite crear usuarios, borrar usuarios ni cambiar la contraseña de otra persona.

---

## 13. Soporte

Para cambios técnicos, recuperación de contraseña, backups o problemas del servidor, contactá al equipo técnico que entregó las cuentas.

Para cambios de contenido, tené presente que la información publicada, las autorizaciones de imagen y los datos de contacto son responsabilidad del cliente.

Antes de publicar nombres o imágenes de menores, asegurate de contar con la autorización correspondiente.

---

**Fin del manual**
