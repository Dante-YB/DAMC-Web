D.A.M.C Web v2.42.12 — Liquid Glass mejorado para PC
=========================================================
Basado directamente en v2.42.11 (que a su vez conserva la v2.42.10).

NOVEDAD PARA PC (desde 1025px)
- Menú de escritorio a pantalla completa con fondo translúcido real.
- Desenfoque de fondo, saturación, reflejos dinámicos y biseles de cristal.
- Barra superior, buscador, tarjetas y accesos rápidos de vidrio.
- Hover y apertura suaves, accesibilidad y opción de movimiento reducido.
- Diseño de PC adaptable en navegadores modernos; respaldo sin backdrop-filter.

SIN CAMBIOS
- Menú de celular y tablet (hasta 1024px): conserva la v2.42.11.
- /login/, /wp-admin/, login facial y recuperación por correo oculta.
- Portada Ultra Premium y todas las demás funciones previas.

INSTALACIÓN: WordPress > Apariencia > Temas > Añadir nuevo > Subir tema.
Realiza copia de seguridad previa a actualizar. Limpia la caché si ves el estilo anterior.

D.A.M.C Web v2.42.11 — Menú Liquid Glass (PC, tablet y celular)

- Añade estética Liquid Glass únicamente a Menú / Secciones, mega menú en PC y menú desplegable móvil: transparencias, desenfoque, biseles y reflejos suaves.
- Los enlaces, la navegación, las secciones personalizadas y el cambio ES/EN siguen funcionando con el sistema existente.
- Legibilidad accesible y diseño alternativo para navegadores sin backdrop-filter; se respeta la reducción de movimiento.
- No modifica el header.php ni el JavaScript del menú; /login/ y /wp-admin/ no reciben el nuevo CSS.
- Mantiene todos los archivos del tema v2.42.10 y las funciones de versiones anteriores.
- Pruebas realizadas: sintaxis PHP, JavaScript, estructura CSS y ZIP. Pendiente prueba visual en hosting real; limpiar cachés.

D.A.M.C Web v2.42.10 — Portada Premium Editorial

- Nuevo hero editorial ES/EN, portada D.A.M.C TV, navegación por secciones, franja de publicaciones reales y diseño más refinado para móvil.
- Sólo cambia el frontend de la portada. Login, recuperación facial, cuenta y /wp-admin mantienen sus archivos originales.

D.A.M.C Web 2.42.9 — Nueva portada Premium · ES / EN
- Rediseño exclusivo de las dos portadas públicas: / y /english/.
- Banner editorial azul noche con detalles rojos/dorados, movimiento discreto (sin Liquid Glass), llamadas a la acción y tarjetas D.A.M.C TV / Live / Novedades.
- Conserva los títulos, textos y fondo personalizable desde el tema anterior; conserva el orden y visibilidad de secciones del Editor de portada Pro.
- Artículos destacados: primera publicación pública con imagen grande y hasta tres publicaciones secundarias. No muestra entradas privadas ni con contraseña. Si no hay publicaciones, hay un estado vacío.
- Mejoras de tarjetas en Explorar, accesos rápidos y navegación adaptable a móvil, tableta y escritorio.
- Las animaciones respetan el ajuste existente Premium / Suave / Desactivado, preferencias de movimiento y prefers-reduced-motion.
- Sin cambios en /login/, reconocimiento facial, recuperación por correo, /wp-admin/ ni el área de cuenta.
- Solo se añade una hoja CSS en las portadas; todas las funciones de 2.42.8 permanecen en el ZIP.
- No se ha hecho instalación ni prueba visual en un WordPress real. Después de instalar, borra cachés y verifica ambas portadas en móvil y PC.

2.42.3 · Pie de administración D.A.M.C
- Reemplaza «Gracias por crear con WordPress» con «D.A.M.C» en el pie de /wp-admin/ mediante el filtro oficial de WordPress.
- Mantiene intactas las funciones de la versión 2.42.2.

2.42.1 — Login sin opción visible de recuperación por correo
- Oculta el enlace de recuperación por correo de /login/?mode=facial.
- Oculta el acceso alternativo por correo de la página biométrica anterior.
- Ajusta los textos de error que invitaban a utilizar el correo directamente.
- Mantiene el envío del código de 6 dígitos tras validar el rostro, el formulario de comprobación, las herramientas de cuenta y los controladores existentes.
- Conserva prensa, mantenimiento por sección, español/inglés y todo el contenido de 2.42.0.

D.A.M.C Web 2.42.0 — Mantenimiento por sección y Sala de prensa · ES / EN

NOVEDADES 2.42.0
- Cierra temporalmente páginas concretas; opcionalmente incluye subpáginas y su pareja ES/EN real.
- Avisos personalizados en español e inglés, vista previa para administradores y fecha opcional de reapertura.
- El cierre muestra un aviso independiente, responde HTTP 503 a visitantes y detiene los formularios de las secciones cerradas antes de procesarlos.
- El estado general indica mantenimiento por sección cuando el estado guardado era operativo. El mantenimiento global y otros estados manuales conservan prioridad.
- Sala de prensa en /sala-de-prensa/ y /english/press/, enlazada en menús, pie, mapa y búsqueda.
- Comunicados publicados con fecha, vista individual y PDF opcional por idioma; listados con paginación.
- Material para medios: fotografías, logos, documentos, vídeo MP4 y kits ZIP, con archivos elegidos desde los medios de WordPress.
- Contacto público de prensa y condiciones de uso configurables, sin datos de ejemplo ni correo de administrador publicado automáticamente.
- Diseño adaptable, modos claro/oscuro, paletas guardadas y animaciones suaves con los controles de movimiento existentes.

CÓMO USAR ESTA VERSIÓN
1. En WordPress, sube este ZIP desde Apariencia > Temas > Añadir nuevo > Subir tema y reemplaza la versión anterior. Entra en administración para crear las dos páginas de prensa. Comprueba la caché.
2. D.A.M.C Web > Mantenimiento por sección: Añadir sección, seleccionar una página publicada, activar el cierre, completar los avisos ES/EN y Guardar cierres.
3. Incluir subpáginas afecta la jerarquía real de páginas. Incluir pareja ES/EN usa las páginas equivalentes existentes; no crea traducciones ni rutas nuevas.
4. La fecha de reapertura utiliza la zona horaria de WordPress. Sin fecha, desmarca Activar cierre y guarda. Con fecha, el cierre deja de aplicarse en las solicitudes posteriores al plazo, sin depender de WP-Cron.
5. La vista previa requiere una sesión de administrador y un enlace con nonce. Los administradores pueden seguir trabajando y pasan por las protecciones anteriores del sitio.
6. Sala de prensa > Comunicados: redacta el español en el título/editor principal; completa título y texto ingleses en el panel ES/EN. Publica cuando esté listo. Cada comunicado puede tener un PDF por idioma.
7. Sala de prensa > Material para medios: indica título, descripción, categoría y archivo público. Completa el título inglés para mostrarlo en la página inglesa. Sin un archivo permitido, el material publicado o programado se guarda como borrador.
8. Sala de prensa > Contacto y uso del material: añade el contacto público y las condiciones de uso, con textos separados ES/EN. Si no defines correo, el enlace conduce a Contacto.
9. Las páginas de prensa existentes conservan contenido, contraseña y estado; la migración solo asigna la plantilla. Puedes editar el texto introductorio desde Páginas.

ALCANCE Y COMPROBACIONES
Todos los cierres están desactivados inicialmente. Inicio, acceso, cuenta, seguimiento privado y estado del sitio no son seleccionables para un cierre. Los avisos no muestran el contenido de la página cerrada, y las listas públicas de estado no muestran títulos de árboles privados, páginas con contraseña o plantillas protegidas.
El buscador omite páginas cerradas; también se filtran las consultas nativas REST de páginas y búsqueda. La edición REST autorizada sigue sujeta a los permisos originales. Los feeds de sismos son compartidos por ES/EN: continúan disponibles mientras una de las dos páginas esté abierta. Estas reglas no sustituyen controles de acceso ni cubren endpoints añadidos por plugins externos.
El tema intenta purgar las cachés compatibles al guardar o detectar un cambio de cierre. Una caché externa/CDN puede requerir purga en el hosting. Las pantallas cerradas solicitan no-cache; confirma el resultado como visitante sin sesión.
La Sala de prensa muestra solo comunicados publicados sin contraseña. Una versión inglesa necesita título y texto inglés reales; no se traducen automáticamente. Los borradores, privados y programados no aparecen antes de publicarse. Los tipos de prensa se gestionan con permisos de administrador y no tienen un endpoint REST público.
Los medios permitidos son PDF, ZIP, JPG/JPEG, PNG, WebP, GIF y MP4, con MIME y extensión coherentes. No se ofrecen adjuntos de reportes, cuentas, páginas protegidas o contenidos privados. Los uploads normales de WordPress tienen URLs públicas: cerrar una página no bloquea un archivo ya compartido. Publica únicamente material destinado a medios.
Verificación local: 57 archivos PHP analizados por un parser; CSS y JavaScript revisados sintácticamente; 13 pruebas de los controles nuevos y 16 pruebas de lectura/colores en simulaciones de navegador. Los manejadores existentes de formularios, PIN, cuentas y CAPTCHA conservan su código. No se ha ejecutado ni instalado esta versión en un WordPress real; quedan pendientes la prueba funcional y visual en tu instalación.

ENGLISH · 2.42.0
Use D.A.M.C Web > Mantenimiento por sección / Section maintenance to close a published page, optionally its real descendants and ES/EN counterpart. Save to apply. Dates use the WordPress timezone; without a date, disable and save to reopen. Administrators retain access through the existing security checks; preview links require an administrator session and a nonce. Guest closure screens return HTTP 503, avoid caching and preserve the existing appearance, accent preferences and reduced-motion controls.
Press room pages: /sala-de-prensa/ and /english/press/. In Sala de prensa, publish press releases and public media assets; use the main title/editor for Spanish and the English fields for English. English releases require both title and body. Drafts, private releases and scheduled releases stay hidden until publication. Releases can link to a different PDF in each language.
Choose public media through the WordPress Media Library: PDF, ZIP, JPG/JPEG, PNG, WebP, GIF or MP4. Asset publication requires a valid file. Configure optional public media contact details and usage terms in Contacto y uso del material. No sample releases, contacts or media permissions are invented.
Normal WordPress uploads remain public file URLs, even when a page is closed. External hosting/CDN caches may need clearing. This ZIP has local parser checks and 29 browser-mock behavior tests; installation, real WordPress behavior and visual checks remain pending.

VERSIÓN ANTERIOR · LECTURA Y COLORES

D.A.M.C Web 2.41.0 — Escuchar artículos y elegir colores · ES / EN

NOVEDADES
- Lector en las publicaciones: Escuchar, Pausar, Continuar y Detener, con progreso.
- Velocidad de 0.75× a 2×, guardada en este navegador.
- Idioma de voz español/inglés y selección entre las voces disponibles en el dispositivo.
- Controles y estados en español o inglés, según la interfaz elegida.
- El selector ES/EN permanece en el artículo; enlaces de novedades, búsqueda, inicio y paginación conservan ese contexto.
- Colores desde el menú y el pie: Original, Azul, Esmeralda, Violeta, Dorado y Rosa.
- El acento cambia botones, enlaces y detalles; cada paleta tiene colores para modo claro y oscuro.
- Preferencia de acento guardada por navegador y sincronizada entre pestañas, con botón para restaurar el original.
- Selector con nombres, controles nativos de teclado, cierre y mensajes de estado.
- Diseño adaptable a móvil; el selector también funciona en mantenimiento.

CÓMO USARLO
1. Actualiza el tema desde Apariencia > Temas > Añadir nuevo > Subir tema y reemplaza la versión anterior. Limpia la caché.
2. Abre una publicación y pulsa «Escuchar»; ajusta idioma, voz y velocidad.
3. En el editor de publicaciones, «D.A.M.C · Idioma del artículo / Article language» configura la pronunciación inicial. Si no se define, se usa el idioma de WordPress: inglés o español.
4. Abre «Colores» en el menú o el pie y elige una paleta. «Restaurar el original» elimina la preferencia de acento.

FUNCIONAMIENTO Y LÍMITES
La lectura utiliza SpeechSynthesis del navegador; no empieza automáticamente. La disponibilidad y calidad de las voces dependen del navegador y dispositivo. Algunas voces pueden usar servicios del proveedor del navegador o del sistema; el tema no envía el artículo a un servidor propio ni genera MP3.
Solo se lee el texto renderizado de la página actual del artículo, incluido el título. Se omiten controles, formularios, navegación, código y contenido oculto. El lector no aparece mientras una publicación esté protegida por contraseña.
La pausa cancela el fragmento de voz activo; Continuar retoma desde el último punto de palabra informado por la voz. Si esa voz no informa puntos de palabra, se repite el fragmento corto actual (hasta 160 caracteres), sin volver al inicio del artículo.
Cambiar idioma o voz cambia la pronunciación, no traduce el contenido. Las publicaciones conservan su texto original. La velocidad y el acento se guardan por separado. Si el navegador bloquea el almacenamiento, los controles siguen funcionando en la página y el selector informa que no pudo guardar.
Los estados de servicio conservan sus colores semánticos. El logo y la línea de marca rojo/azul mantienen su identidad; la paleta personaliza los acentos comunes.
Las animaciones existentes y sus controles de pausa/movimiento reducido se conservan.

ENGLISH
Posts now include read-aloud controls: Listen, Pause, Continue and Stop, progress, a saved 0.75×–2× speed, and Spanish/English voice selection. The article-language field sets initial pronunciation. Switching ES/EN keeps the same article and changes the interface, without translating the text.
Colors in the menu/footer offers six named palettes, adapted for light/dark mode, with a saved browser preference, cross-tab sync and Restore original. Maintenance includes the color picker too.
Speech requires a supported browser and available voices. Playback starts only after clicking Listen. Pausing cancels the current short fragment; Continue resumes at the last available word marker. Voices without word markers repeat that fragment, up to 160 characters. The theme reads the currently rendered article page and does not create an audio file.

VALIDACIÓN
Sintaxis PHP/JavaScript/CSS y contenido del ZIP comprobados. Lógica de reproducción, pausa, velocidad, idioma, voces, progreso, almacenamiento y sincronización comprobada con simulaciones locales. Paletas revisadas para contraste del texto y botones.
Pendiente verificar instalación, aspecto y voces en un WordPress real y en los dispositivos de destino.

HISTORIAL

D.A.M.C Web 2.40.0 — Buscador avanzado y Centro de novedades ES/EN

NUEVO
- /buscar/ y /english/search/: filtros Todo, Páginas, Publicaciones y Secciones.
- Búsqueda nativa paginada; los filtros y el idioma se conservan al navegar.
- Las páginas se buscan en el idioma seleccionado; las publicaciones conservan su idioma original.
- El filtro Secciones encuentra accesos reales por nombre, descripción y palabras relacionadas.
- Solo se muestran páginas y publicaciones publicadas, sin contraseña; se excluyen las rutas internas, PIN, cuenta y gabinete privado, incluidos sus descendientes.
- /novedades/ y /english/news/: anuncios activos y publicaciones recientes, con filtros y paginación independiente.
- Accesos desde inicio, menú móvil, menú de secciones de PC, pie y mapa inglés.
- Diseño claro/oscuro para móvil y PC; entradas suaves y movimiento opcional usando el control del tema y la preferencia del dispositivo.

CÓMO PUBLICAR UN ANUNCIO
1. Actualiza el tema y abre el panel de WordPress: las páginas nuevas se crean desde administración/activación.
2. Abre «Anuncios D.A.M.C» > «Añadir anuncio».
3. Escribe el título y mensaje en español en el editor principal.
4. Completa «English title» y «English message» para mostrar el aviso en inglés. No se traduce automáticamente.
5. Opcional: marca Importante, añade enlaces por idioma y fecha «Visible hasta».
6. Publica o programa el anuncio con los controles habituales de WordPress. Los borradores no se muestran.
La fecha de caducidad es inclusiva según la zona horaria configurada en WordPress. Si usas caché de página, límpiala cuando publiques o caduque un aviso.
No se crean anuncios ni publicaciones de ejemplo. Un sitio sin contenido muestra estados vacíos útiles.
Los anuncios quedan guardados en WordPress; su panel y presentación están vinculados a este tema.

ENGLISH
- Advanced search: Pages, Posts and Sections, with native pagination and preserved filters.
- News center: active ES/EN announcements plus recent posts; responsive light/dark design and optional gentle motion.
- Write Spanish in the main announcement editor; fill English title/message to show an English version.
- Original posts are not automatically translated. No sample announcements are published.

VALIDACIÓN
Código PHP y CSS analizado, filtros/rutas/caducidad revisados y ZIP comprobado. Pendiente verificar instalación y apariencia en un WordPress real.

D.A.M.C Web 2.39.0 — Página 404 Pro ES / EN

MEJORAS DE LA PÁGINA 404
- Nueva composición: explicación clara, búsqueda visible, tarjeta visual 404
  y accesos a En Vivo, ayuda, contacto y mapa del sitio en el idioma elegido.
- Diseño adaptable a móvil y escritorio, con superficies sólidas y acentos
  rojo/dorado, compatible con modo claro y oscuro.
- Trazado decorativo animado una sola vez. Respeta pausa, modo suave y la
  preferencia de movimiento reducido; el contenido permanece visible sin JS.
- Búsqueda con etiqueta, campo requerido y contexto damc_lang=en en inglés.
- Dirección solicitada escapada, mostrando solo la ruta y no los parámetros.
- Botón Página anterior opcional cuando la referencia es del mismo origen
  y hay historial; no se muestra sin JavaScript o con referencias externas.
- Título y descripción de error en español/inglés, respuesta HTTP 404 y noindex.
- Los nuevos recursos se cargan únicamente en páginas 404.

PRUEBA EN WORDPRESS
Actualiza el tema con este ZIP desde Apariencia > Temas > Añadir nuevo.
Limpia la caché y prueba dos rutas que no existan, por ejemplo:
/una-pagina-que-no-existe/ y /english/a-page-that-does-not-exist/
Comprueba búsqueda, enlaces, modo claro/oscuro y pausa de animaciones.
Si existe alguna de esas páginas, cambia el último segmento por otro nombre.

VERIFICACIÓN
Sintaxis PHP, CSS y JavaScript y contenido del ZIP verificados localmente.
Comprobaciones de la navegación opcional con referencias internas, externas,
inválidas y sin historial. Pendiente prueba visual y funcional en WordPress.

HISTORIAL

D.A.M.C Web 2.38.0 — Premium Navigation & Motion ES / EN

NOVEDADES
- Ruta de navegación con la jerarquía real de las páginas y enlace al idioma
  equivalente en las secciones que tienen pareja ES/EN.
- Cabeceras interiores coherentes, incluyendo las secciones inglesas.
- Índice desplegable en artículos y textos con tres o más títulos H2 visibles:
  enlaces directos, sección actual, foco de teclado y margen para la cabecera.
- Progreso de lectura también en privacidad y términos.
- Animaciones coordinadas según el tipo de contenido. Los elementos anidados
  comparten su entrada y no vuelven a animarse al cambiar la preferencia.
- Detección de contenido añadido y paneles abiertos después de cargar la página.
- Preferencia de movimiento guardada y sincronizada entre pestañas.
- Controles en Apariencia > Personalizar > D.A.M.C Web · Navegación y animaciones:
  modo coordinado, suave o inicialmente desactivado; índice activable.
- Preferencia de movimiento reducido del dispositivo con prioridad.
- Traducción completa al inglés de los textos base de privacidad y términos,
  más respuestas de ayuda. Las páginas inglesas admiten contenido del editor.
- Contacto y soporte en inglés incluyen ahora la verificación exigida por el
  servidor, local o Google reCAPTCHA cuando está configurado, con etiquetas
  y campos asociados en inglés.
- Consulta de reportes en inglés con nonce, CAPTCHA y token firmado existentes:
  estado, progreso y fechas, más acceso al historial completo en español.
- Las tres hojas de presentación se sirven en un único archivo combinado,
  conservando el orden de la cascada. En las vistas normales se cargan dos
  archivos CSS del tema en vez de cuatro. Fuentes editables conservadas.

IDIOMAS Y COBERTURA
La presentación común se aplica a las plantillas españolas e inglesas, incluidas
las páginas especiales, privadas y de mantenimiento. El contenido editorial y
las herramientas avanzadas del tema conservan su idioma original. No se añade
traducción automática. Las páginas inglesas de cuenta, TV y sismos mantienen los
accesos a sus herramientas compartidas. ANIMACIONES.txt detalla las plantillas.

INSTALACIÓN
Sube el ZIP desde Apariencia > Temas > Añadir nuevo > Subir tema.
Reemplaza la versión anterior, limpia la caché y revisa la vista previa.
El ZIP conserva la carpeta raíz damc-web y la identidad del tema.

VERIFICACIÓN
PHP y CSS analizados sin errores de sintaxis; JavaScript comprobado y lógica
probada en escenarios locales: preferencias, pausa, movimiento reducido,
foco, grupos, contenido dinámico, índice ES/EN y callbacks antiguos.
Orden y correspondencia del CSS combinado comprobados; integridad del ZIP.
Pendiente prueba visual en navegador y prueba funcional en tu WordPress.
Este archivo no instala el tema ni cambia la base de datos por sí mismo.

PARA EDITAR ESTILOS
Edita assets/css/refresh.css, motion.css o universal.css y ejecuta:
python3 tools/build-assets.py
Esto reconstruye assets/css/presentation.css. Mantenimiento usa motion.css
 y universal.css directamente para conservar su diseño independiente.

HISTORIAL

D.A.M.C Web 2.37.0 — Complete Motion ES / EN

MEJORAS
- Estilo común para portada, perfil, equipo, contacto, cuenta, reportes,
  consultas, FAQ, privacidad, términos, búsqueda y páginas genéricas.
- Animaciones de entrada también en login, Juan, Gabinete 2046, Avanza
  contigo, sismos, D.A.M.C TV, Live, avisos, página 404 y mantenimiento.
- El motor evita animar controles, mapas, cámaras y reproductores.
- Las animaciones de elementos anidados se agrupan en una sola entrada.
- Control de movimiento disponible también en documentos independientes.
- Botón Volver arriba y mejores tablas, formularios y estados de foco.
- Pantalla 404 bajo /english/ y mantenimiento con interfaz inglesa.
- Se conservan el PIN, permisos, recuperación y funciones del tema.

IDIOMAS
Las interfaces ES/EN existentes reciben la misma renovación visual.
Las publicaciones y las páginas especiales mantienen su idioma original.
No se añade traducción automática. ANIMACIONES.txt enumera la cobertura.

INSTALACIÓN
Sube el ZIP desde Apariencia > Temas > Añadir nuevo > Subir tema.
Reemplaza la versión anterior, limpia LiteSpeed y revisa la vista previa.

VERIFICACIÓN
Sintaxis PHP, JavaScript y CSS; lógica de movimiento y contenido del ZIP.
Pendiente prueba visual en navegador y prueba funcional en tu WordPress.
Este archivo no instala el tema ni modifica la base de datos por sí mismo.

HISTORIAL

D.A.M.C Web 2.36.0 — Motion Pro ES / EN

- Portadas ES y EN con la misma composición y animaciones progresivas.
- Navegación, aviso oficial, estado, modo claro/oscuro y controles en su idioma.
- Las búsquedas iniciadas en inglés mantienen la interfaz inglesa y su paginación.
- Los artículos se muestran en su idioma original: no hay traducción automática.
- Personalizador: título y descripción independientes para la portada inglesa.
- Animaciones también en tarjetas y páginas internas inglesas.
- Botón para pausar el movimiento y respeto de la preferencia del dispositivo.

INSTALACIÓN
Apariencia > Temas > Añadir nuevo > Subir tema. Reemplaza el tema actual,
limpia LiteSpeed y revisa la vista previa. Abre / y /english/ para comparar.
Personalizar > D.A.M.C Web · English homepage permite editar la portada EN.
Las funciones existentes y las páginas protegidas siguen en el paquete.

VALIDACIÓN
Sintaxis PHP/JS/CSS, idioma de controles y lógica de animación revisados.
Pendiente verificación visual en navegador y prueba funcional en el hosting.
No se ha instalado automáticamente en tu WordPress.

HISTORIAL

D.A.M.C Web 2.35.0 — Motion Pro

- Entrada escalonada de secciones y tarjetas al llegar a la pantalla.
- Órbita y destello de bienvenida en el panel D.A.M.C TV (animaciones finitas).
- Apertura animada del menú, zoom suave en portadas y respuesta de botones.
- Barra de progreso de lectura en publicaciones.
- Botón Pausar/Activar animaciones al pie; la preferencia queda guardada.
- Respeta el movimiento reducido del dispositivo, también al cambiarlo en vivo.
- Contenido visible sin JavaScript y sin bibliotecas de animación externas.

Instala desde Apariencia > Temas > Añadir nuevo > Subir tema, reemplaza el
actual y limpia LiteSpeed. Revisa la vista previa antes de activar.
Validación: sintaxis y pruebas de lógica local. Pendiente prueba visual en
navegador y prueba funcional completa en tu WordPress.

HISTORIAL

D.A.M.C Web 2.34.0 — Edición Pro

CAMBIOS
- Portada con panel gráfico original de D.A.M.C TV, sin recursos externos.
- Iconos vectoriales, jerarquía editorial, novedades con portada alternativa.
- Buscador dentro de los menús de escritorio y móvil.
- La navegación por teclado incluye los campos de búsqueda.
- El menú se conserva abierto cuando cambia solo la altura del móvil.
- Publicaciones con imagen destacada, tiempo de lectura y navegación entre entradas.
- Paginación en resultados de búsqueda y entradas divididas en páginas.
- Pie de página, tarjetas, formularios y estados de foco unificados.
- Pie en inglés también en las subsecciones inglesas.

INSTALAR
Apariencia > Temas > Añadir nuevo > Subir tema. Selecciona este ZIP y reemplaza
la versión anterior. Revisa la vista previa y limpia LiteSpeed después.
El título y texto principal conservan los ajustes del Personalizador.
Las publicaciones se gestionan desde Entradas en WordPress.

VALIDACIÓN
Sintaxis PHP/JS/CSS y estructura ZIP revisadas. No se ha probado en un
WordPress instalado ni en navegador. Formularios, correo y sesiones requieren
comprobación en el hosting. La versión no se instala automáticamente.

HISTORIAL

D.A.M.C Web 2.33.0 — Renovación del sitio

NOVEDADES
- Portada con composición editorial, azul noche, rojo y detalles dorados.
- Últimas tres entradas publicadas automáticamente, con imagen, fecha y resumen.
- Buscador nativo de WordPress y accesos a TV, contacto y novedades.
- Tarjetas, formularios y modos claro/oscuro más legibles.
- Menús cerrados fuera de la navegación por teclado; botones de tema con estado accesible.
- Cuenta regresiva de septiembre oculta después de su vencimiento.
- Se conserva la limpieza visual del parámetro i, cuenta, reportes y páginas existentes.

INSTALACIÓN
1. Guarda una copia del tema anterior y una copia de seguridad de WordPress.
2. Apariencia > Temas > Añadir nuevo > Subir tema: selecciona este ZIP.
3. Si WordPress lo pide, elige Reemplazar el actual con el subido.
4. Vacía la caché de LiteSpeed y recarga el navegador.
5. Publica entradas en Entradas > Añadir nueva para llenar Novedades.
6. El título y texto de portada siguen disponibles en el Personalizador.

El paquete modifica el tema; la instalación en el sitio es manual.
Se revisó la sintaxis PHP, JavaScript y CSS. No se pudo ejecutar una prueba
visual en navegador ni una prueba de contacto, correo, sesiones o servicios
externos en el hosting del usuario. Comprueba la vista previa antes de activar.
El historial y las instrucciones de las funciones existentes siguen debajo.

D.A.M.C Web 1.1.0 · Complete

Tema WordPress construido sobre una base limpia y responsive.

Incluye:
- Home, Perfil, Equipo, En Vivo y Contacto.
- Mensajes de contacto guardados en bandeja privada.
- Reportar error con ID único, seguimiento, estados Nuevo/Revisando/Resuelto, historial y captura opcional de hasta 20 MB.
- Panel privado /errores-del-sitio/ para administración.
- Detección de sistema operativo, dispositivo y navegador en reportes; IP visible solo para administración.
- Centro de cuenta con inicio de sesión propio, cambio de contraseña, sesiones activas, actividad reciente, preferencias de privacidad, cambio de correo con código, historial de contraseña e historial de solicitudes de eliminación.
- Protección de acceso: 5 intentos fallidos -> bloqueo temporal de 15 minutos.
- Página Estado del sitio + historial reciente: Todo funcionando, Incidencia leve, Servicio degradado, Interrupción parcial, Fuera de servicio y Mantenimiento.
- Página 503 de mantenimiento.
- FAQ, mapa visual y compatibilidad con /wp-sitemap.xml.
- Redes sociales configurables en el Personalizador.
- Suscripción de correo con lista privada de suscriptores.
- Política de Privacidad y Términos.
- 404 personalizada.
- Modo claro/oscuro.
- Menú móvil con un único controlador JS, sin loaders ni interceptores globales de enlaces.

INSTALACIÓN
1. Escritorio -> Apariencia -> Temas -> Añadir tema -> Subir tema.
2. Selecciona el ZIP y actívalo.
3. Entra una vez al Escritorio: el tema crea/repara sus páginas.
4. Apariencia -> D.A.M.C Web: configura el Estado del sitio y mantenimiento.
5. Apariencia -> Personalizar: configura texto principal, correo, directo y redes sociales.

NOTAS
- El cambio de correo, avisos y notificaciones dependen de que wp_mail() funcione en el hosting.
- El límite real de capturas también depende del límite de subida configurado por el servidor.
- Las solicitudes de eliminación no borran una cuenta automáticamente: quedan pendientes para revisión administrativa.

1.1.1: añade aviso oficial desplegable D.A.M.C. con información de dominios autorizados y HTTPS, responsive y sin JavaScript adicional.

1.1.2: menú premium renovado para PC y celular, navegación en cápsula, En Vivo destacado, Cuenta separada y panel móvil simple sin redirecciones especiales.
1.1.3: añade animación pulsante al indicador de Estado del sitio y al punto de En Vivo, respetando reducción de movimiento.

1.1.4: rediseña la página En Vivo con reproductor premium, estados editables, horario, plataforma, panel de ayuda y mejor responsive móvil.

1.1.5: footer premium, bloque Síguenos y logos SVG para X, Instagram, YouTube y TikTok; botones visibles aunque falte configurar URL y newsletter mejorada.

1.1.6: rediseña Consultar estado del reporte con búsqueda Pro, progreso visual, resumen público seguro, historial mejorado y responsive móvil.

1.1.7: añade animación de llenado y brillo al progreso del reporte, pulso en la etapa actual y entradas suaves en resumen e historial, respetando reducción de movimiento.


Versión 1.1.8
- Consultar estado del reporte: animación mejorada de barra, porcentaje y pasos.
- Efecto de brillo más limpio dentro de la barra.
- Conteo visual del porcentaje al cargar.


Versión 1.1.9
- Errores del sitio: muestra la captura adjunta dentro del panel privado.
- Añade botón de borrado con confirmación sin JavaScript global.
- Al borrar definitivamente un reporte también se elimina su captura adjunta.


Versión 1.2.0
- Modo Mantenimiento Pro: título y mensaje editables.
- Fecha/hora opcional de finalización con cuenta regresiva.
- Desactivación automática al terminar y vuelta a “Todo funcionando”.
- HTTP 503, Retry-After y noindex/noarchive para buscadores.
- Administradores pueden seguir navegando con normalidad.
- Diseño responsive para celular con botones Reintentar y Contactar soporte.

1.2.1: hace visible el control de Estado y mantenimiento en un menú propio D.A.M.C Web y también desde Apariencia.

1.2.2: añade Estado del sitio dentro de Centro de cuenta, con estado actual, último cambio y acceso a la página de estado.

1.2.3: corrige estado público desincronizado por caché; purga cachés al cambiar Estado del sitio y sincroniza barra, Home, footer y Centro de cuenta con el estado actual.

1.2.4: mejora En Vivo y añade fecha editable de transmisión, tarjeta de calendario, metadatos Fecha/Hora/Plataforma y mejoras responsive.

1.2.5: En Vivo muestra la fecha completa separada en Día, Mes y Año, además del día de la semana y la fecha completa.


Versión 1.2.6
- Corrige la fecha de En Vivo para que siempre aparezca.
- Añade campos separados Día, Mes y Año en el Personalizador.
- Reutiliza automáticamente el campo de fecha completo anterior si existe.

1.2.7: rediseña el estado sin programación de En Vivo como hero editorial premium dentro del sitio real, con fecha, mensaje, badge, calendario decorativo y responsive.

1.2.8: la fecha del bloque editorial de En Vivo usa siempre la fecha actual del sitio según la zona horaria configurada en WordPress.

1.2.9: la fecha actual de En Vivo usa formato español: 7 de septiembre de 2026.

1.3.1: rediseña la página Equipo con hero, tarjetas pro, sección de forma de trabajo y CTA de contacto.

1.3.2: añade “Tu ChatGPT” a Conoce al equipo como Asistente IA, manteniendo un tercer espacio editable.

1.3.3: agrega animación visible al estado “Activo” dentro de la página Equipo, con pulso del punto verde, brillo suave y movimiento sutil del indicador.

1.3.4: muestra ChatGPT también en el hero de Equipo como integrante visual, con tarjeta GPT verde, etiqueta D.A.M.C + ChatGPT y animación suave.

1.3.5: cambia el nombre visible “Tu ChatGPT” por “ChatGPT” en la página Equipo; mantiene rol Asistente IA, estado Activo y diseño.

1.3.6: corrige caché móvil de la página En Vivo enviando encabezados no-cache y forzando actualización de la versión del tema.

1.3.7: rediseña la página 404 con búsqueda integrada, accesos rápidos, panel visual, animaciones suaves y mejor responsive móvil.

1.3.8: elimina la Biografía automática duplicada de Perfil y deja únicamente el contenido administrado desde WordPress.


Versión 1.3.9
- Centro de cuenta: ID único y estable por usuario.
- Estado de cuenta Activa / Restringida / Pendiente, administrable desde el perfil de usuario en WordPress.
- Nivel e insignias de usuario, con edición administrativa.
- Personalización con avatar y banner locales (JPG/PNG/WEBP), con vista previa y eliminación.
- Códigos de recuperación de un solo uso, almacenados solo como hashes y mostrados una sola vez al generarlos.
- Los códigos pueden confirmar cambios sensibles dentro de una sesión ya iniciada; no permiten iniciar sesión.
- Mejoras responsive para celular y animaciones suaves respetando reducción de movimiento.


Versión 1.4.0
- CAPTCHA propio firmado en Contacto, Reportar error del sitio y Consultar estado del reporte.
- No depende de Google reCAPTCHA ni de plugins externos.
- Validación del CAPTCHA se realiza en servidor y los desafíos vencen a los 30 minutos.
- Añade honeypot anti-bot en Reportar error y en la consulta pública de reportes.
- Consultar estado exige CAPTCHA para accesos públicos directos; tras validarlo usa un enlace temporal firmado de 15 minutos.
- Al crear un reporte, el usuario recibe acceso inmediato a su estado mediante el mismo mecanismo firmado.
- Diseño responsive para PC y celular, con compatibilidad de movimiento reducido.


Versión 1.4.1
- Añade Google reCAPTCHA v2 con casilla “No soy un robot” a Contacto, Reportar error y Consultar estado del reporte.
- Panel D.A.M.C Web → Google reCAPTCHA para Site Key, Secret Key y tema oscuro/claro.
- Validación real en servidor mediante Google siteverify y comprobación del hostname.
- Mantiene CAPTCHA local como respaldo mientras no estén configuradas ambas claves.
- Widget adaptado para pantallas móviles pequeñas.

1.4.2: rediseña Consultar estado del reporte con flujo de 3 pasos, formulario más limpio, Google reCAPTCHA integrado, botón principal al final, avisos de privacidad compactos y mejor responsive móvil.

1.4.3: rediseña Contacto y Reportar error del sitio con flujo de pasos, formularios más claros, Google reCAPTCHA integrado, contadores de texto, nombre de archivo adjunto, paneles de privacidad/ayuda y mejoras responsive.

1.4.4: rediseña Centro de cuenta como Dashboard Pro con navegación interna, vista general, perfil completado, resumen de protección, dispositivo actual, login renovado y mejoras responsive/visuales sin cambiar la lógica de cuenta.

1.4.5: corrige Centro de cuenta en celular; mantiene visibles dashboard, navegación, hero y panel de login, y refuerza no-cache para evitar versiones móviles antiguas.

1.4.6: rediseña la sección Síguenos del footer con logos sociales premium, brillo por plataforma, nombre y descripción, y adaptación específica para PC y celular.

1.4.7: elimina las descripciones bajo los logos de X, Instagram, YouTube y TikTok; mantiene logo, nombre y diseño premium en PC y celular.

1.4.8: añade animación Pro a X, Instagram, YouTube y TikTok en PC y celular: pulso de neón, halo suave, microflotación y feedback al tocar, respetando reducción de movimiento.

1.4.9: añade insignia dorada “Verificado” únicamente para usuarios con rol Administrator, visible en el Centro de cuenta e identidad de cuenta; no es editable por usuarios normales.


Versión 1.5.0
- Rediseño En Vivo Studio Pro para PC y celular.
- Hero nuevo con estado, acciones y señales de confianza.
- Reproductor con barra superior, plataforma, marca visual y pie mejorado.
- Paneles de estado, programación y ayuda reorganizados.
- Franja inferior de información rápida.
- Estado sin programación mejorado y panel visible también en celulares angostos.

1.5.1: mejora En Vivo con resumen de transmisión, cuenta regresiva real cuando hay fecha/hora, controles de pantalla completa y copiar enlace, reproductor más tipo streaming, flujo visual sin programación y mejoras responsive.

1.5.2: rediseña En Vivo como Broadcast Studio Pro: hero cinematográfico, tarjeta de próxima señal, ticker informativo, reproductor con marco técnico, paneles laterales refinados y estado STAND BY mejorado para PC y celular.

1.5.3: corrige el acceso a Errores del sitio. Repara/publica automáticamente /errores-del-sitio/, refresca reglas de enlaces permanentes una vez y añade acceso directo en D.A.M.C Web → Errores del sitio para administradores.

1.5.4: crea la página Avanza contigo con identidad visual propia y menú exclusivo solo en esa página. Añade la ubicación de menú “Menú Avanza contigo” en Apariencia → Menús; si no se asigna un menú, usa navegación interna por secciones como respaldo. El menú principal del resto del sitio no cambia.

1.5.5: rediseña Avanza contigo como landing premium con hero más fuerte, menú exclusivo refinado, resumen visual, objetivos Pro, recorrido por etapas, novedades y CTA renovados; mantiene el menú normal de D.A.M.C Web fuera de esta página y mejora el responsive móvil.

1.5.6: rediseña Avanza contigo como Signature Experience premium, con hero cinematográfico, panel visual, pilares, recorrido, novedades, CTA, navegación exclusiva con sección activa y progreso de lectura.

1.5.7: rediseña Avanza contigo como Editorial Signature Pro: hero editorial, panel visual premium, franja manifiesto, objetivos renovados, recorrido, consola de novedades, CTA y menú exclusivo en cápsula para PC y móvil.

1.5.8: renueva /wp-admin con estilo D.A.M.C Pro, dashboard propio con estado/contadores/accesos rápidos, hub en la barra superior y mejoras responsive sin ocultar herramientas de WordPress ni plugins.

1.5.9: cambia el saludo del Escritorio de “¡Te damos la bienvenida a WordPress!” a “¡Te damos la bienvenida a D.A.M.C Web!” sin modificar el resto del panel.

1.6.0: elimina del /wp-admin el menú del logo de WordPress (Acerca de WordPress, Únete, WordPress.org, Documentación, Aprende WordPress, Soporte y Sugerencias), manteniendo el resto de la barra y el acceso D.A.M.C.

1.6.1: rediseña el Escritorio /wp-admin con bienvenida D.A.M.C propia, métricas, accesos rápidos, mejor distribución de widgets y elimina Borrador rápido/Eventos y noticias de WordPress para administradores.

1.6.2: rediseña el Escritorio como Control Center D.A.M.C, elimina columnas vacías y el widget duplicado, sustituye los widgets nativos repetitivos por un resumen técnico integrado y conserva widgets de plugins.

1.6.3: elimina las referencias visuales a WordPress dentro de los paneles D.A.M.C de /wp-admin y reemplaza la tarjeta técnica por “Sistema · Operativo”.

1.6.4: elimina el logo y menú desplegable de WordPress de la barra superior tanto en /wp-admin como al navegar el sitio con sesión iniciada.

1.6.5: añade botón Panel visible solo para administradores en el header del sitio y acceso directo a /wp-admin desde el menú D.A.M.C de la barra superior.

1.6.6: el acceso del header muestra “Iniciar sesión” para visitantes desconectados y cambia automáticamente a “Panel” para administradores autenticados; usuarios conectados sin permisos administrativos no ven el acceso a /wp-admin.

1.6.7: rediseña la presentación del sitemap XML nativo con identidad D.A.M.C Web, vista oscura premium, resumen, enlaces legibles y responsive móvil, manteniendo intacta la estructura XML para buscadores.


1.6.8: añade D.A.M.C Web SEO Pro con panel propio, títulos y descripciones SEO, Open Graph, X Cards, Schema.org, imagen social, meta box por página/entrada, noindex para páginas privadas y compatibilidad para no duplicar etiquetas con plugins SEO conocidos.


1.6.9: añade Google Search Console a D.A.M.C Web → SEO. Permite pegar el token o la etiqueta meta completa, guarda solo el código y publica automáticamente <meta name="google-site-verification"> en el <head> del sitio para verificar una propiedad de Prefijo de URL.

1.7.0: corrige los caracteres \n visibles causados por la salida SEO/Search Console, mantiene las etiquetas meta dentro de <head> y aclara que la verificación integrada usa Search Console → Prefijo de URL → Etiqueta HTML.

1.7.1: Speed Pro. Desactiva recursos de emojis innecesarios, difiere JavaScript del tema, carga Google reCAPTCHA con async/defer y preconnect solo en sus páginas, retrasa la sincronización pública de estado fuera del render inicial y convierte YouTube en En Vivo a carga bajo demanda usando youtube-nocookie.com. Añade content-visibility al footer para reducir renderizado fuera de pantalla.


1.7.2: crea /login/ como portal de acceso D.A.M.C Web, con diseño premium responsive, mostrar/ocultar contraseña, Recordarme, recuperación de contraseña, redirección segura al Panel para administradores, noindex/no-cache y acceso disponible durante mantenimiento.

1.7.3: integra recuperación de contraseña completa en /login/: solicitar enlace, confirmación de correo, enlace D.A.M.C personalizado, crear contraseña nueva, medidor de seguridad, enlaces vencidos/inválidos y pantalla de éxito; sin mostrar el flujo visual nativo del CMS.

1.7.4: cambia la recuperación de contraseña a código temporal de 6 dígitos enviado por correo. Añade verificación, reenvío con espera, expiración a 15 minutos, máximo de intentos y aviso administrativo si wp_mail() devuelve fallo. Mantiene compatibilidad con enlaces de recuperación antiguos.


1.7.5: añade SMTP integrado en D.A.M.C Web → SMTP. Permite servidor, puerto, TLS/SSL, autenticación, usuario, contraseña/App Password, remitente y correo de prueba. Los códigos de recuperación de 6 dígitos y demás llamadas a wp_mail() usan automáticamente SMTP cuando está activo.

1.7.6: corrige la versión visual del footer. La versión se obtiene directamente del encabezado de style.css del tema activo para evitar que se muestre metadata obsoleta como 1.3.6.

1.7.7: rediseña la pantalla 503 de mantenimiento con estilo premium, mejor móvil, estado técnico, cuenta regresiva y añade una vista previa segura para administradores desde Estado y mantenimiento.

1.7.8: refuerza la pantalla real de mantenimiento: 503 para visitantes, bypass solo para administradores, vista previa anti-caché, control específico para LiteSpeed y aviso claro en el Escritorio cuando el mantenimiento está activo.

1.7.9: añade versión viva del tema en el footer mediante un endpoint interno no-cache, para evitar que LiteSpeed u otra caché deje visible un número antiguo.

1.8.0: añade botón “Iniciar sesión” a la pantalla real de mantenimiento, enlazado al portal /login/ de D.A.M.C Web y disponible también en móvil.
1.8.2: mantiene la interfaz normal azul de D.A.M.C Web y añade únicamente una línea de acento rojo/azul debajo del menú en todas las páginas.
1.8.3: mejora la página de inicio con hero refinado, accesos rápidos, tarjetas más modernas, estado del sitio mejor presentado y ajustes responsive, manteniendo el menú azul y la línea rojo/azul.


1.8.4: mejora el menú en PC y celular con mejor espaciado, panel móvil más limpio, botón de cierre, accesos rápidos y fondo superpuesto para abrir/cerrar sin lag.

1.8.5: añade una cuenta regresiva global visible en todas las páginas hasta el 16 de septiembre de 2026, responsive para PC y celular.

1.8.6: fija la cuenta regresiva al 16 de septiembre de 2026 a las 00:00 según America/Santiago y muestra en vivo la hora de Chile, independientemente del país o zona horaria del visitante.

1.8.7: añade animación a la cuenta regresiva global con efecto de brillo suave, pulso en segundos y pequeñas transiciones al cambiar los números.

1.8.8: aumenta un poco el brillo suave de la barra de cuenta regresiva con reflejo más visible y línea inferior con glow rojo/azul más sutil.

1.8.9: aumenta un poco más el brillo suave de la barra con reflejo más notorio, glow rojo/azul más visible y barrido luminoso ligeramente más frecuente.

1.9.0: añade la cuenta regresiva global también a todas las páginas de /wp-admin, con hora de Chile, animación y brillo suave responsive.

1.9.1: añade una página de carta con la foto original, diseño responsive y soporte para reemplazarla mediante imagen destacada. También agrega acceso “Carta” al menú principal.

1.9.2: corrige la página a “Recuerdo de Juan”, cambia la URL a /carta-de-amigo/ y migra automáticamente la página anterior si ya existía.

1.9.3: aclara en la página Recuerdo de Juan que la carta original fue creada por Juan para Dante, tanto en la presentación como debajo de la imagen y en las tarjetas informativas.

1.9.4: quita el acceso “Carta” del menú principal. La página /carta-de-amigo/ se mantiene disponible mediante enlace directo.

1.9.5: protege /carta-de-amigo/ con PIN numérico. PIN temporal inicial 1609; puede cambiarse desde D.A.M.C Web > PIN Carta en /wp-admin. El acceso usa cookie firmada temporal de 12 horas y la página se marca noindex/nofollow.

1.9.6: rediseña /carta-de-amigo/ con estilo más premium, hero moderno, tarjetas informativas, mensaje destacado y mejor composición responsive, manteniendo el PIN y la imagen original.

1.9.7: añade un panel de servidor web real en Estado del sitio, con comprobación en vivo, dominio, HTTPS, familia de servidor, PHP general, latencia y hora de última comprobación en Chile. No expone IP ni versiones sensibles del servidor.

1.9.8: añade País del servidor en Estado del sitio. La ubicación se estima desde el servidor mediante una consulta externa, se guarda 12 horas en caché y nunca expone la IP pública en la interfaz.

1.9.9: añade /ruso/ como página rusa independiente dentro del mismo sitio, con cabecera, contenido y footer en ruso, además de un menú propio distinto al menú principal.

2.0.0: convierte /ruso/ en un mini-sitio ruso completo con páginas hijas para perfil, equipo, directo, contacto, FAQ, estado, reportes, cuenta, mapa, privacidad, términos, acceso y Avanza contigo; todas comparten menú y footer rusos independientes.

2.0.1: añade el botón RU al menú principal de la versión española para entrar directamente al mini-sitio ruso.

2.0.2: corrige el menú móvil en Android/Chrome para impedir que el overlay quede activo y borroso al cerrar o cargar la página. Mantiene RU/ES y el menú responsive.

2.0.3: compacta el menú móvil y deja el selector RU/ES siempre visible junto al botón de cierre, evitando que quede fuera de pantalla.

2.0.4: corrige el menú móvil para mostrar una sola X, mantener RU/ES visible arriba, reducir la altura de botones y suavizar el fondo del overlay.

2.0.5: unifica y mejora todos los menús ES/RU para PC y móvil, separa el selector de idioma en escritorio, usa dos columnas en móvil, mejora estados activos, scroll, foco, Escape y accesibilidad del menú.

2.0.6: añade un menú fullscreen exclusivo para PC inspirado en navegación institucional: fondo claro, logo D.A.M.C, cierre superior, enlaces grandes en columnas y panel lateral; conserva el menú móvil 2.0.5.

2.0.7: limita el menú fullscreen institucional exclusivamente a PC (desde 1025 px). Tablet y celular mantienen el menú compacto, sin pantalla completa.

2.0.8: cambia únicamente el menú fullscreen de PC a azul oscuro D.A.M.C con texto claro, detalles azul brillante y acento rojo/azul; tablet y móvil mantienen sus colores actuales.

2.0.9: añade /status/ como página independiente de estado del sitio, sin menú ES/RU, con estado general, servidor, país, latencia, historial y actualización automática.

2.1.0: cambia el contador global y de /wp-admin a días calendario inclusivos; el 12 de septiembre muestra 5 días hasta el 16, manteniendo hora de Chile.

2.1.1: rediseña la página En Vivo con estilo Broadcast Pro, centro de control de señal, panel de estado más profesional, reproductor protagonista y mejoras responsive.

2.1.2: rediseña la página En Vivo con una presentación institucional inspirada en una portada de noticias en directo, con cabecera azul oscura, mensaje central elegante, ilustración arquitectónica y reproductor reorganizado.

2.1.3: reemplaza la ilustración arquitectónica de la página En Vivo por una imagen gráfica D.A.M.C como fondo visual de la sección de espera.

2.1.4: reemplaza la imagen D.A.M.C de En Vivo por arte tipográfico D.A.M.C generado directamente con HTML/CSS, sin depender de una imagen externa.

2.1.5: elimina el fondo oscuro, borde y sombra del arte D.A.M.C en En Vivo, dejando solo el contorno tipográfico sobre el fondo normal de la página.

2.1.6: agrega brillo azul suave y profundidad sutil al arte tipográfico D.A.M.C en la página En Vivo, manteniendo el fondo limpio y sin caja.

2.1.7: cambia el título principal de En Vivo de “Live News” a “Live”.

2.2.0: rediseña profundamente la página En Vivo como Broadcast HQ con hero cinematográfico, Signal Center, hora de Chile en vivo, ticker, reproductor premium, flujo de emisión, accesos rápidos y diseño móvil rehecho.

2.2.1: ajusta el arte D.A.M.C de En Vivo para mostrar el texto completo, centrado y sin recortes en PC, tablet y celular, manteniendo el brillo suave.

2.2.2: hace que todas las filas de “Significado de los estados” se muestren como tarjetas completas de ancho total, no solo la fila actual.

2.2.3: cambia el selector de Estado del sitio en wp-admin por tarjetas de ancho completo para todos los estados, facilitando elegir Incidencia leve, Servicio degradado, Interrupción parcial, Fuera de servicio y Mantenimiento.

2.2.4: agrega el campo “Parte o servicio afectado” en Estado y mantenimiento, para indicar qué sección está caída o limitada, y lo muestra también en las páginas públicas de estado.

2.2.5: corrige la cuadrícula pública de servicios para que no muestre “Interrupción parcial” en todos los bloques. Ahora solo la parte afectada usa el estado seleccionado y el resto se mantiene en funcionamiento normal.

2.2.6: añade RAM y GPU al panel “Servidor del sitio web”. La RAM usa datos del sistema cuando están disponibles y la GPU muestra el hardware detectado o “No detectada” cuando el hosting no lo expone.

2.2.7: amplía “Servidor del sitio web” con hora del servidor, uptime, país/ciudad estimados del hosting, último reinicio cuando está disponible, temperaturas CPU/GPU cuando el sistema expone sensores y max_execution_time de PHP.

2.2.8: agrega ASN y proveedor de red al bloque Servidor del sitio web. Los datos se obtienen junto con la ubicación estimada del hosting y no muestran la IP pública.

2.2.9: elimina del panel Servidor del sitio web las métricas GPU, Uptime, Último reinicio y Temperatura CPU/GPU. Se mantienen RAM, hora del servidor, ubicación, ASN/proveedor de red, PHP y tiempo máximo de ejecución.

2.3.0: rediseña el footer completo como Footer Studio: paneles premium para navegación, bloque de marca refinado, redes sociales integradas, newsletter moderna, fondo con profundidad y mejor adaptación móvil.

2.3.1: añade soporte para cuentas secundarias en X, Instagram, YouTube y TikTok. El footer puede mostrar más logos sociales con una segunda fila configurable desde el Personalizador.

2.3.2: oculta automáticamente las cuentas sociales secundarias que no tengan URL configurada; solo aparecen X 2, Instagram 2, YouTube 2 o TikTok 2 cuando existe un enlace.

2.3.3: añade Linktree a las redes sociales del footer y agrega etiquetas visuales ‘Principal’, ‘Secundaria’ y ‘Nueva cuenta’. Las cuentas secundarias siguen apareciendo solo si tienen enlace configurado.

2.3.4: oculta Linktree del footer cuando no tiene URL y evita mostrar badges Principal/Secundaria/Nueva cuenta en botones sin configurar.

2.3.5: mejora visual premium del footer con chips de marca, descripciones en paneles de navegación, enlaces con hover más elegante y newsletter más refinada.

2.4.0: crea la página independiente /gabinete-presidencial-2046/ con menú propio, hero presidencial, gabinete, ministerios, prioridades y agenda 2046.

2.4.1: corrige el 404 de /gabinete-presidencial-2046/ creando/reparando la página automáticamente y añade una ruta de respaldo que carga la plantilla aunque WordPress todavía no haya refrescado los enlaces permanentes.

2.4.2: mejora la página Gabinete Presidencial 2046 con una sección institucional inspirada en portales gubernamentales: tarjetas-resumen, buscador de ministerios y listado organizado de ministerios.

2.4.3: convierte cada ministerio del Gabinete Presidencial 2046 en un enlace interno directo a su cartera asignada y hace clicables las etiquetas de ministerios.

2.4.4: convierte los enlaces de ministerios en URLs reales con /, creando páginas individuales bajo /gabinete-presidencial-2046/ministerio-de-.../ y una plantilla propia para cada cartera.

2.4.5: actualiza el número de versión del tema, manteniendo las páginas reales de ministerios bajo /gabinete-presidencial-2046/.

2.4.6: reemplaza los enlaces con # del menú de Gabinete Presidencial 2046 por páginas reales con /: /gabinete/, /ministerios/, /prioridades/ y /agenda-2046/. Crea automáticamente esas páginas y añade una plantilla propia para cada sección.

2.4.7: añade la página real /gabinete-presidencial-2046/presidente/ y agrega Presidente al menú principal, móvil y páginas de ministerios del especial 2046.

2.4.8: agrega una cuenta regresiva en tiempo real hacia el 1 de enero de 2046, exclusiva de /gabinete-presidencial-2046/. No aparece en las subpáginas de Presidente, Gabinete, Ministerios, Prioridades, Agenda ni ministerios individuales.

2.4.9: cambia la cuenta regresiva exclusiva de /gabinete-presidencial-2046/ para finalizar el 11 de marzo de 2046 a las 00:00 hora de Chile.

2.5.0: protege únicamente /gabinete-presidencial-2046/ con contraseña. Incluye pantalla de acceso presidencial, sesión de 12 horas, contraseña inicial 2046 y panel para cambiarla desde D.A.M.C Web > Contraseña Gabinete 2046. Las subpáginas del proyecto siguen públicas.

2.5.1: extiende la contraseña de Gabinete Presidencial 2046 a Portada, Presidente, Gabinete, Ministerios, Prioridades y Agenda 2046–2050 usando la misma sesión de acceso.

2.5.2: añade la página Vicepresidente exclusivamente dentro de /gabinete-presidencial-2046/vicepresidente/, la integra al menú de la sección y la protege con la misma contraseña del Gabinete 2046.

2.5.3: actualiza a Juan como Vicepresidente de la República y Ministro del Interior en la página de Vicepresidencia, el Gabinete Presidencial 2046 y la ficha del Ministerio del Interior.

2.6.0: rediseño integral de todo el portal Gabinete Presidencial 2046: navegación más profesional, portada con accesos rápidos, nuevas vistas para Presidente/Vicepresidente/Gabinete/Ministerios/Prioridades/Agenda, páginas ministeriales enriquecidas y mejoras visuales de acceso protegido.

2.7.2: menú fullscreen estilo portal institucional solo para /gabinete-presidencial-2046/, activado en escritorio con diseño inspirado en panel editorial y accesos rápidos del gabinete.
2.7.0: rediseño EXECUTIVE UI completo para /gabinete-presidencial-2046/: barra ejecutiva con hora de Chile, progreso de lectura, navegación premium, portada y hero refinados, Executive Briefing, tarjetas y subpáginas elevadas, animaciones discretas, ministerios/agenda/prioridades mejorados y pantalla de contraseña reforzada visualmente. Mantiene rutas, protección, cuenta regresiva y estructura 2046.

2.7.2: corrige el menú del Gabinete 2046. El megamenú estilo institucional aparece solo en /gabinete-presidencial-2046/, con panel blanco, 3 columnas, columna lateral, CLOSE y fondo lineal; subpáginas y ministerios vuelven a su navegación normal.

2.7.3: corrige la alineación del botón MENÚ en la portada de Gabinete Presidencial 2046; ahora queda a la derecha, junto a D.A.M.C Web, en vez de centrado en el encabezado.

2.7.8: corrige el arte del menú Gabinete 2046: La Moneda se muestra completa y más proporcionada, con la bandera chilena centrada sobre el techo y el mástil integrado visualmente al edificio.

2.8.0: elimina la imagen decorativa de La Moneda y la bandera del menú fullscreen del Gabinete Presidencial 2046, dejando el panel más limpio y minimalista.

2.8.1: mejora premium del menú fullscreen 2046: nueva jerarquía por secciones, fondo presidencial con profundidad, panel institucional lateral, mejores hover, espaciado, tipografía y accesibilidad visual.

2.9.0: rediseño mayor de la portada /gabinete-presidencial-2046/: panel ejecutivo del hero, bloque de Presidencia/Vicepresidencia, métricas de gobierno, ministerios destacados, roadmap hacia el 11 de marzo de 2046 y footer presidencial ampliado. Mantiene contraseña, cuenta regresiva, menú fullscreen, URLs y páginas internas.

2.9.2: Dante queda identificado como Presidente de la República en la portada y la página de Presidencia del proyecto Gabinete Presidencial 2046. Juan se mantiene como Vicepresidente de la República y Ministro del Interior.

2.9.4: corrige y rediseña el footer de Gabinete Presidencial 2046 con CSS final aislado, tarjetas separadas, navegación ordenada, estado del portal y responsive mejorado.

2.9.5: define explícitamente el período presidencial completo desde el 11 de marzo de 2046 hasta el 11 de marzo de 2050; actualiza portada, roadmap, agenda, footer, páginas internas y tarjetas de período sin cambiar la cuenta regresiva previa al inicio de 2046.

2.10.0: rediseño del menú y la portada de /gabinete-presidencial-2046/ con inspiración visual institucional de la Casa Blanca: panel fullscreen claro para escritorio, tipografía editorial, accesos principales reordenados, columna lateral institucional y refinamiento del briefing inicial.

2.10.1: agregado banner superior dentro del menú fullscreen de /gabinete-presidencial-2046/ con identidad presidencial, estado del portal, período 2046–2050 y accesos rápidos.

2.10.2: coloca el banner solicitado arriba del menú principal del especial /gabinete-presidencial-2046/ y de sus páginas internas, manteniendo visible el menú compacto. También retira el banner que se había agregado dentro del menú fullscreen.

2.10.3: usa la imagen portal_presidencial_de_chile_2046.png como banner superior del especial /gabinete-presidencial-2046/ y de sus páginas internas, colocada arriba del menú principal.

2.10.4: convierte la imagen del portal presidencial en un banner full-width real, de borde a borde, arriba del menú de /gabinete-presidencial-2046/ y sus páginas internas. Se eliminan el marco, bordes redondeados y badges superpuestos.

2.10.5: corrige el banner full-width: ahora aparece solo en /gabinete-presidencial-2046/, fuera del header sticky, por lo que ya no se queda pegado ni tapa el contenido al hacer scroll. Las páginas internas vuelven a mostrar solo el encabezado normal.

2.10.6: rediseña la header de toda la sección Gabinete Presidencial 2046 con estilo presidencial premium: mejor marca 46, tipografía, espaciado, botones MENÚ/D.A.M.C Web, sticky compacto al hacer scroll y responsive móvil.

2.10.7: unifica la header presidencial mediante un único componente compartido y la aplica a Portada, Presidente, Vicepresidente, Gabinete, Ministerios, Prioridades, Agenda 2046–2050 y todas las páginas individuales de ministerios.

2.10.8: corrige definitivamente la header de toda la familia /gabinete-presidencial-2046/ renderizándola desde wp_body_open según la ruta. La misma header ahora se fuerza en Presidente, Vicepresidente, Gabinete, Ministerios, Prioridades, Agenda 2046–2050 y páginas individuales de ministerios; el banner gráfico permanece solo en la portada.

2.10.9: corrige definitivamente la header en todas las páginas internas de /gabinete-presidencial-2046/ insertándola directamente en las plantillas de sección y ministerios, en lugar de depender de wp_body_open.

2.10.10: muestra el banner/header gráfico completo en todas las páginas de /gabinete-presidencial-2046/ (Presidente, Vicepresidente, Gabinete, Ministerios, Prioridades, Agenda y ministerios individuales). El banner no es sticky; solo la barra de navegación queda fija, evitando solapamientos.

2.10.12: corrige el bug real del banner/header gráfico: la función ya no se limita a la portada exacta y ahora permite todas las rutas bajo /gabinete-presidencial-2046/, incluyendo Presidente, Vicepresidente, Gabinete, Ministerios, Prioridades, Agenda y ministerios individuales.

2.10.16: corrige la cuenta regresiva global. El contador vuelve a mostrar horas, minutos y segundos correctamente y, durante el día anterior al 16 de septiembre, muestra “Cuenta regresiva · Mañana”.

2.24.1: cambia la URL de la página privada Recuerdo de Juan de /carta-de-amigo/ a /juan/. Migra automáticamente la página existente, conserva la protección por PIN y redirige la URL antigua a /juan/.

2.25.0: rediseña /sismos/ como un dashboard premium inspirado en el concepto Sismos Chile: último evento, mapa de Chile con puntos reales del CSN, resumen por magnitud, fuente oficial, estado de conexión y tabla de sismos recientes. Los datos siguen siendo reales y se actualizan automáticamente cada 60 segundos.

2.25.1: mejora el radar de /sismos/ para mostrar un mapa de Chile más reconocible, con silueta completa, línea costera iluminada y archipiélagos del sur, manteniendo los eventos reales del CSN.

2.25.2: agrega radar animado, neón reforzado y mejor lectura visual del mapa sísmico de Chile en /sismos/, manteniendo la conexión automática con el CSN.

2.25.3: agrega regiones de Chile reales, zoom por macrozona y alerta visual automática cuando se detecta un sismo M5+ en /sismos/.

2.25.4: corrige la estructura del ZIP para instalación directa en WordPress. Conserva regiones reales, zoom por zona y alerta visual M5+.

2.26.0: reemplaza la silueta aproximada de /sismos/ por un mapa geográfico interactivo real de Chile con OpenStreetMap y límites de las 16 regiones, zoom Norte/Centro/Sur/Austral, alerta visual M5+, marcadores reales del CSN, región por evento y actualización automática cada 60 segundos.

2.28.0: rediseño Ultra Pro de /sismos/: panel Evento en foco, botón para enfocar el sismo más fuerte, filas clicables, cuenta regresiva a la próxima actualización, mapa Leaflet con tratamiento premium, más Liquid Glass y responsive mejorado. Mantiene datos reales del CSN, regiones reales, zoom por zona y alerta visual M5+.

2.28.1: agrega imagen de portada cuando D.A.M.C TV no está en vivo, configurable desde wp-admin mediante URL.

2.28.2: corrige la imagen offline de D.A.M.C TV, elimina una comprobación prematura del embed, agrega portada interna garantizada, fallback si falla una URL personalizada y vista previa en wp-admin.

2.29.0: D.A.M.C TV puede usar un archivo MP4 directo como señal, con autoplay opcional, repetición continua y selección desde la Biblioteca de medios; sin YouTube, Twitch ni HLS.

2.30.0: agrega /instagram-hackeada/, una página pública de aviso de seguridad para informar que la cuenta de Instagram fue comprometida y advertir a seguidores sobre mensajes, enlaces y códigos sospechosos.

2.30.1: agrega la hora del incidente (15:10, hora de Chile) en /instagram-hackeada/.

2.30.2: cambia la hora del incidente de Instagram a un período de 15:10 a 15:19, hora de Chile.

2.30.3: actualiza /instagram-hackeada/ como incidente resuelto: cuenta comprometida a las 15:10 y recuperada a las 15:19, hora de Chile.

2.30.4: agrega en /instagram-hackeada/ una sección con el aviso de seguridad recibido de Meta y la captura proporcionada, manteniendo el estado de cuenta recuperada a las 15:19.

2.31.0: agrega /login/validacion-facial/ con recuperación biométrica mediante WebAuthn/Passkeys. La biometría ocurre en el dispositivo (Windows Hello, rostro, huella o PIN) y D.A.M.C Web no recibe ni almacena imágenes faciales. Integra acceso desde /login/ y permite registrar/eliminar la credencial desde una sesión activa.

2.31.1: corrige la visibilidad de la recuperación biométrica en /login/, añade el botón también dentro de “Olvidaste tu contraseña” y refuerza /login/validacion-facial/ contra 404/reglas de enlaces permanentes antiguas.

2.31.2: mueve la recuperación biométrica dentro de /login/?mode=biometric para evitar 404 en hostings donde la ruta anidada /login/validacion-facial/ no se resuelve correctamente. Los botones de /login/ ahora usan esta ruta interna estable.

2.31.3: mejora la búsqueda de la cuenta para WebAuthn, comprueba que la credencial se guarde correctamente y agrega “Probar biometría ahora” para verificarla antes de cerrar sesión. También muestra mensajes distintos cuando la cuenta no tiene biometría configurada.

2.31.4: corrige la reconfiguración biométrica que podía provocar NotAllowedError, aumenta el tiempo de WebAuthn a 120 segundos y muestra mensajes claros para cancelación, timeout, HTTPS, navegador no compatible o credencial ausente en el dispositivo.

2.31.5: cambia la experiencia de /login/?mode=biometric a validación facial, enfocada en Windows Hello Face. Aclara que el navegador no puede obligar exclusivamente el uso de rostro y que Windows puede ofrecer PIN como alternativa.

2.32.0: reemplaza Windows Hello/WebAuthn en la interfaz de recuperación por D.A.M.C Face ID con cámara del navegador y face-api.js. El usuario registra un descriptor facial cifrado estando conectado; al recuperar, el rostro debe coincidir y luego se exige el código enviado al correo antes de cambiar la contraseña. No guarda una fotografía facial.

2.32.1: el enlace “¿Olvidaste tu contraseña?” en /login/ abre directamente el modo facial (/login/?mode=facial). La recuperación por correo queda como alternativa secundaria.

2.32.2: mejora exclusivamente el menú de la base 2.32.1. PC: mega menú fullscreen más limpio, accesos grandes, panel lateral y accesos rápidos de estado/En Vivo/Soporte/Cuenta. Tablet y celular: panel compacto con cabecera fija, iconos, estado activo claro, cierre visible, overlay y scroll seguro. No incluye el tema WOM.

2.32.3: elimina el mini-sitio ruso. Se dejan de crear /ruso/ y todas sus páginas hijas, se eliminan sus accesos RU del menú y se borran del tema page-ruso.php y page-ruso-section.php. Al entrar al administrador después de actualizar, la migración elimina definitivamente las páginas /ruso/ existentes y los elementos de menú que apuntaban a ellas.

2.32.4: añade una única página inglesa en /english/. Incluye portada en inglés, secciones About/Explore/Services/Help, menú EN/ES para PC y celular, mega menú en inglés cuando se visita /english/ y footer inglés. No crea un mini-sitio ni páginas hijas.

2.32.5: /english/ recibe un menú propio e independiente. Añade la ubicación de menú de WordPress “English Menu”; cuando está configurada, la página inglesa usa ese menú tanto en celular como en el mega menú de PC. Si no existe un menú personalizado, usa un fallback en inglés. Mantiene un único botón ES para volver al sitio español.

2.32.6: convierte /english/ en una versión inglesa completa. Crea páginas hijas para Profile, Team, Live, D.A.M.C TV, Contact, Write to us, Earthquakes, FAQ, Site status, Support, Report status, Account Center, Site map, Privacy, Terms y Sign in. El menú EN usa estas rutas y el selector EN/ES cambia a la página equivalente cuando existe. Los formularios de contacto, soporte y acceso reconocen lang=en para volver a la versión inglesa.

2.32.7: añade /empresa/ para D.A.M.C SpA y /english/company/. Incluye campos configurables en el Personalizador para Razón social, RUT/e-RUT, actividad y enlace público al e-RUT. No se publica ningún RUT por defecto.

2.32.8: elimina las páginas /empresa/ y /english/company/ y sus accesos de menú. D.A.M.C SpA y el RUT/e-RUT configurable se mantienen, pero se muestran de forma compacta en el footer. Si 2.32.7 ya creó esas páginas, la actualización las elimina junto con los elementos de menú asociados.

2.32.9: mueve D.A.M.C SpA y los datos RUT/e-RUT a una barra legal inferior de ancho completo bajo el footer. La barra muestra razón social, RUT, acceso e-RUT, nombre del sitio y año. Es responsive y mantiene los datos configurables del Personalizador.

2.32.10: cambia la barra inferior por una franja corporativa inspirada en la referencia: redes sociales centradas y una línea legal con Razón Social, RUT, Dirección Casa Matriz, Representante Legal, Teléfono, correo opcional y enlace e-RUT. Añade esos campos al Personalizador. Los datos no configurados se muestran como “No publicado”.

2.32.11: renovación visual general Ultra Pro sin cambiar la identidad D.A.M.C. Mejora header, tarjetas, botones, formularios, footer, newsletter, copyright y la franja corporativa D.A.M.C SpA. Corrige espacios excesivos del footer, compacta las redes sociales, organiza los datos legales en columnas y mejora PC/tablet/celular. No modifica las funciones existentes ni reintroduce el tema WOM.

2.32.12: Signature UI. Amplía el sitio en pantallas grandes, mejora la jerarquía visual, renueva el hero de Inicio, añade un dock de accesos rápidos, refuerza Estado/Explorar/Herramientas, da más presencia al footer, newsletter y franja D.A.M.C SpA, y mejora la adaptación en tablet/celular. Conserva funciones, inglés, facial, D.A.M.C TV, sismos y el resto del tema.

2.32.13: Footer clean. Se elimina el bloque “Suscríbete a D.A.M.C Web” del pie del sitio, se compacta el footer y se deja una estructura más limpia en PC y celular.

2.32.14: elimina el bloque duplicado “Síguenos” del footer principal. Las redes sociales quedan solo en la franja corporativa D.A.M.C SpA.

2.32.15: corrige definitivamente las redes duplicadas. Elimina del footer español el bloque “Síguenos” y deja X, Instagram, YouTube y TikTok únicamente en la franja corporativa D.A.M.C SpA. También incluye una regla CSS de respaldo para impedir que un bloque antiguo vuelva a mostrarse.

2.32.16: Speed+. Carga CSS minificado, convierte imágenes pesadas de Juan/Portal 2046/aviso Meta a WebP, difiere JavaScript y Leaflet, evita solicitudes AJAX de estado innecesarias, detiene el contador global una vez finalizado, elimina CSS/JS de WordPress no usados en las plantillas del tema, añade content-visibility para contenido fuera de pantalla y configura caché/compresión de recursos estáticos mediante .htaccess cuando el servidor Apache lo admite.

2.32.17: Header Pro. En PC deja el botón Menú para abrir el mega menú y muestra solo Home, En Vivo y Cuenta como accesos principales. Compacta EN/ES, Panel y modo oscuro. Perfil, Equipo, Contacto, FAQ y Reportar error quedan dentro del mega menú. En celular/tablet se conserva el menú completo. También corrige enlaces españoles que apuntaban por error a rutas inglesas.

2.32.18: mejora específicamente el header en PC. Home, En Vivo y Cuenta permanecen juntos sin el gran espacio vacío del centro; Menú queda junto al logo y EN/Panel/modo oscuro se mantienen alineados a la derecha. El header también queda un poco más bajo y compacto. Tablet/celular no cambia.

2.32.19: Admin Speed+. Optimiza /wp-admin sin quitar funciones: el Dashboard deja de recorrer todos los mensajes/reportes con consultas de metadatos individuales; usa consultas agregadas y caché de 45 s, carga admin.css minificado, elimina el contador administrativo ya finalizado y su JavaScript global, difiere el JS del Dashboard, pausa el reloj cuando la pestaña está oculta, reduce Heartbeat a 60 s fuera de los editores y limita el filtro de bienvenida al Escritorio.

2.32.20: Header PC con un solo menú. En escritorio se oculta el botón “Menú / Secciones” para evitar duplicidad con la navegación rápida (Home, En Vivo, Cuenta). En móvil y tablet el botón sigue funcionando normal.

2.32.21: elimina de PC la barra rápida Home / En Vivo / Cuenta. El header de escritorio vuelve a usar únicamente el botón “Menú / Secciones” para abrir el mega menú, manteniendo EN/ES, Panel y modo oscuro a la derecha. En tablet y celular se conserva el comportamiento normal.

2.32.22: Home Pro refinado. Reduce espacio vacío del hero en PC, mejora escala y tipografía, hace el estado operacional verde, añade “Proyecto Digital” y una fila de metadatos en la tarjeta Identidad Digital (Sitio, Idiomas y Versión). Conserva únicamente el botón Menú / Secciones en PC.

2.32.23: mueve el botón “Menú / Secciones” al lado derecho del header en PC, justo antes del selector EN/ES. El logo D.A.M.C Web queda a la izquierda y EN/Panel/modo oscuro permanecen a la derecha. Tablet y celular no cambian.

2.32.24: renueva En Vivo en español y crea la misma experiencia completa en /english/live/. Ambas versiones comparten el mismo reproductor, estado, fecha, horario, plataforma, cuenta regresiva, Broadcast Flow, Signal Center, accesos rápidos y hora de Chile. Añade cambio ES/EN dentro de Live, D.A.M.C TV, traducciones completas y etiquetas JS bilingües. Se mantiene la carga diferida de YouTube.

2.32.25: Theme Refresh Pro general. Refina tipografía, espaciado, tarjetas, botones, formularios, header, footer, páginas inglesas, Home y Live HQ. Añade mejores estados hover/focus, un enlace “Saltar al contenido” para accesibilidad, mejor adaptación responsive y compatibilidad con reduced motion. No cambia la estructura ni las funciones principales del sitio.

2.32.26: limpia automáticamente el parámetro “?i=1” de la barra de direcciones usando history.replaceState, sin recargar la página ni crear bucles de redirección. Conserva otros parámetros y el fragmento # si existen.

2.32.27: elimina automáticamente cualquier parámetro “i” de la URL visible, incluyendo ?i=1, ?i=2, ?i=3, ?i=4 y cualquier otro valor. Conserva otros parámetros y fragmentos # sin recargar la página.


2.42.2 · Centro de seguridad, Panel admin Pro y Personalización
- Historial de hasta 12 accesos exitosos por usuario con detección aproximada de nuevos navegadores; sin guardar IP ni ubicación. Borrado mediante acción autenticada y nonce.
- Centro de cuenta: historial en Seguridad, sesiones existentes intactas, accesos a personalización visual; recuperación por correo continúa oculta como opción de entrada.
- /wp-admin: se corrige la función ausente del resumen de dashboard; métricas calculadas con agregados y caché de 45 s. Nuevo submenu D.A.M.C Web > Panel Pro y widget de vista rápida para administradores.
- Personalización visual: colores existentes + tamaño de texto, espaciado y movimiento. Se guarda localmente en cada navegador, con restablecimiento de visualización.
- No se alteran los endpoints de reconocimiento facial ni su segundo paso de código por correo.

2.42.4 — Suite Pro (WordPress)
- Registro de actividad: últimos 250 eventos de administración y acceso (sin IP ni contraseñas), filtro y borrado.
- Seguridad avanzada: revisión de HTTPS, WordPress, plugins, estado de bloqueo de inicio de sesión existente, pingbacks XML-RPC desactivados y alertas de nuevo navegador opcionales.
- Rendimiento: medición real del tiempo de procesamiento PHP de los paneles, consultas SQL, memoria y últimas 20 muestras. No mide tiempos de carga del navegador.
- Copias de seguridad: descargar/restaurar JSON limitado a configuración pública del tema; no incluye base de datos, medios, usuarios ni respaldo completo del sitio. Enlace al exportador estándar de WordPress.
- Apariencia Pro: nombre, marca/logo, paletas, redondeo de elementos y texto del footer desde el Personalizador, aplicados al sitio público.
- Panel Pro actualizado con accesos a los cinco módulos. Mantiene login facial, verificación de seis dígitos y enlaces de recuperación por correo ocultos.


2.42.5 · Herramientas Pro
- Sesiones: /wp-admin/ > D.A.M.C Web > Sesiones. Lista sesiones WordPress, detecta dispositivo y navegador sin revelar IP ni tokens, permite cerrar una sesión remota, todas las de otro usuario, o las demás de la propia cuenta. Las sesiones administradas por proveedores externos pueden requerir su propio panel.
- SEO: diagnóstico de últimas 40 páginas/entradas, metadatos personalizados, imágenes y noindex; conecta con SEO del tema existente y detecta plugins SEO.
- Detector 404: registro aproximado de hasta 200 rutas sin consultas, cookies ni IP; descarta bots frecuentes y permite crear/borrar hasta 100 redirecciones 301 internas, evitando bucles evidentes.
- Accesibilidad avanzada: control flotante ES/EN con contraste, subrayado de enlaces, foco de teclado, interlineado y reducción de animaciones. Preferencias almacenadas solo en el navegador.
- Imágenes: revisión de últimas 70 imágenes, tamaño y texto ALT; decoding async en imágenes de WordPress y opción desactivada por defecto de crear sub-tamaños WebP para subidas futuras si el editor del servidor lo soporta. No convierte imágenes anteriores ni sobrescribe originales.
- Todas las funciones 2.42.4 se preservan, incluido el login facial y la recuperación por correo oculta.

2.42.6 — Traducciones ES / EN, anuncios programados, editor de portada y animaciones Premium
- D.A.M.C Web > Traducciones ES / EN: edita etiquetas y títulos principales de ambas portadas y abre los editores de las páginas equivalentes. Las traducciones son manuales; no se usa ningún API externo ni traducción automática.
- D.A.M.C Web > Editor de portada Pro: ordena y muestra/oculta siete secciones en ambas portadas, personaliza sus títulos y textos en ES / EN, fondo opcional de imagen de la biblioteca y estilo de animaciones.
- Anuncios D.A.M.C (CPT ya existente): ventana opcional desde/hasta en horario configurado de WordPress, visualización en novedades y/o aviso superior. Requiere una publicación publicada; los anuncios programados por WordPress siguen requiriendo WP-Cron.
- Los visitantes pueden descartar un aviso superior desde el navegador; su decisión se conserva solo en ese navegador.
- Animaciones Premium sin Liquid Glass, respetando motion preferences del dispositivo y controles de movimiento previos.
- Conserva el login facial y la recuperación por correo oculta; la 2.42.5 y sus herramientas administrativas se mantienen.


2.42.7 — Suite Next Generation
- Monitor HTTP interno por WP-Cron cada 15 minutos, historial de hasta 96 comprobaciones y prueba manual. WP-Cron depende del tráfico del sitio; no garantiza vigilancia continua sin cron del servidor.
- Menú inteligente ES/EN con hasta 8 accesos rápidos configurables en el Menú / Secciones actual.
- Mantenimiento global programado por fechas según la zona horaria de WordPress, sin sustituir el mantenimiento manual ni por sección.
- Historial real de versiones detectadas tras activar la función en este WordPress.
- Centro de soporte que reúne reportes y mensajes: tickets internos, estados y enlaces a respuesta y seguimiento existente.
- Constructor de páginas: cuatro patrones Gutenberg y creación de borradores desde /wp-admin/.
- Conserva la autenticación facial, recuperación por correo oculta como opción visible y las demás funciones 2.42.6.

2.42.8: Centro de protección (datos agregados por hora sin guardar IP ni contraseñas, alertas opt-in por correo), D.A.M.C Live Studio (gestión central ES/EN), Actualizador del tema (consulta de catálogo JSON HTTPS + SHA-256 anunciado, sin instalación automática) y Panel de cuenta Pro (resumen, atajos, actividad). Conserva login facial, segundo factor, recuperación por correo oculta y suite anterior.
