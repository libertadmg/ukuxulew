# Plan de Rediseño Integral — Ukux Ulew (`ulew.com`)
## Transformación hacia un Prontuario Informativo de Salud, Nutrición y Bienestar Integral

---

## 1. Visión General y Cambio de Paradigma

El sitio actual de **Ukux Ulew** (*Corazón de la Tierra*) está estructurado como una plataforma comercial de servicios clínicos, reservas de consultas, retiros presenciales y tienda botánica en línea (con precios en MXN, carrito de compras y middleware de captura de leads).

El objetivo de este rediseño es **transformar completamente el sitio en un Prontuario Informativo Editorial** alineado al 100 % con la filosofía de Ukux Ulew:
- **Cero ventas y cero oferta de servicios:** se eliminan precios, carrito de compras, checkout, agenda de sesiones, catálogo comercial de retiros y captura de leads comerciales.
- **Conocimiento vivo y accesible:** cada página funciona como una guía clara, estructurada y práctica orientada a personas interesadas en la filosofía del sitio.
- **Tres ejes rectores de orientación:**
  1. **Salud Integral** (ritmos circadianos, descanso, sistema nervioso, escucha corporal y prevención cotidiana).
  2. **Nutrición Consciente** (alimento como medicina viva, fuego digestivo/*Agni*, cocina estacional, especias y microbiota, sin dietas restrictivas ni culpa).
  3. **Bienestar Integral y Saberes Ancestrales** (Ayurveda práctico, *Dinacharya*, *Ritucharya*, boticario informativo, respiración y movimiento consciente).

---

## 2. Diagnóstico del Estado Actual (Auditoría Técnica)

### Lo que se conserva y potencia
- **Arquitectura PHP ligera y portátil:** `public/index.php`, `app/router.php`, `app/url.php` y `.htaccess` (compatible con Apache/LiteSpeed en raíz o subdirectorio).
- **Sistema visual multi-tema:** los 3 temas ya desarrollados (`organico`, `nocturno`, `editorial`) en `public/assets/css/themes/` y la tipografía editorial (`Cormorant Garamond` + `Plus Jakarta Sans`), ideales para lectura prolongada.
- **Identidad visual y banco fotográfico:** logo SVG adaptativo (`ukux-logo.svg`) y gran parte de las fotografías editoriales en `public/assets/images/` (`filosofia-hero.jpg`, `filosofia-miel.jpg`, `hero-inicio.jpg`, `hero-nutricion.jpg`, `ayurveda-hero.jpg`, `ayurveda-ritucharya.jpg`, `habitos-hero.jpg`, `habitos-guia.jpg`, `yoga-hero.jpg`, etc.).

### Lo que se elimina o reconvierte
| Elemento actual | Ubicación | Acción en el rediseño |
|---|---|---|
| Carrito de compras y drawer lateral | `app/layout.php`, `public/assets/js/app.js` | **Eliminar** por completo |
| Precios MXN, `ux_mxn()`, botones "Añadir" | `app/data.php`, vistas de tienda/servicios | **Eliminar** por completo |
| Bloque `ux_related_block()` (productos y retiros) | `app/layout.php` | **Reemplazar** por `ux_related_guides()` (lecturas y fichas relacionadas) |
| Middleware de captura de intenciones / leads | `app/middleware/*`, `intent-middleware.js/.css` | **Desactivar y retirar** (o limitar solo a un formulario opcional de contacto editorial sin fines comerciales) |
| Vistas comerciales (`tienda`, `producto-detalle`, `servicios`, `nutricion-planes`, `nutricion-programas`, `retiros`, `retiro-detalle`, `reservar`, `confirmacion`) | `app/views/*` y subcarpetas en `public/` | **Retirar** y redirigir (301) hacia las secciones informativas equivalentes |
| CTAs de venta ("Agendar Sesión", "Iniciar Proceso", "Ir a la Tienda") | Navbar, Hero, Footer y cierres de página | **Sustituir** por navegación de lectura ("Explorar prontuario", "Siguiente guía", "Ir al glosario") |

---

## 3. Nueva Arquitectura de Información (Mapa del Prontuario)

El sitio se organiza como una **biblioteca viva de consulta** con navegación clara, rutas limpias y lectura transversal entre temas:

| Nueva Ruta | Sección / Página | Propósito Informativo |
|---|---|---|
| `/` | **Portada del Prontuario** | Manifiesto breve de Ukux Ulew, mapa visual de los pilares del prontuario, acceso directo por tema (Salud, Nutrición, Ayurveda, Boticario, Calma) y guías destacadas para comenzar. |
| `/filosofia` | **Filosofía y Raíz** | *Corazón de la Tierra*: principios éticos, saberes ancestrales, linaje medicina, relación respetuosa con la naturaleza y puente entre tradición y ciencia. |
| `/salud` | **Salud Integral** *(Hub)* | Panorama del equilibrio cuerpo-mente: ritmos biológicos, descanso, regulación del estrés y prevención en la vida diaria. |
| `/salud/ritmo-circadiano-y-descanso` | **Ritmo Circadiano y Descanso** | Guía práctica de luz natural, ciclos de sueño, despertar consciente e higiene nocturna. |
| `/salud/sistema-nervioso-y-estres` | **Sistema Nervioso y Calma** | Cómo reconocer el desgaste cotidiano, pausas somáticas, manejo del estrés y señales de escucha corporal. |
| `/salud/habitos-cotidianos` | **Hábitos Sostenibles (*Dinacharya*)** | Construcción de rutinas realistas de mañana, mediodía y noche sin rigidez. |
| `/nutricion` | **Nutrición Consciente** *(Hub)* | Principios de alimentación real, bio-individualidad y vínculo entre comida, energía y emociones. |
| `/nutricion/fuego-digestivo-y-microbiota` | **Fuego Digestivo (*Agni*) y Microbiota** | Cómo funciona la digestión desde el Ayurveda y la evidencia actual: señales de equilibrio, fermentados, fibra y horarios. |
| `/nutricion/alimentacion-estacional` | **Alimentación Estacional (*Ritucharya*)** | Cómo adaptar alimentos, temperaturas y cocciones según el clima y las estaciones del año en México. |
| `/nutricion/especias-y-cocina-viva` | **Especias y Cocina Medicinal** | Guía práctica de especias cotidianas (cúrcuma, jengibre, hinojo, cardamomo, comino), combinaciones digestivas y bases culinarias saludables. |
| `/ayurveda` | **Sabiduría Ayurvédica** *(Hub)* | Introducción clara al Ayurveda como herramienta de autoconocimiento cotidiano. |
| `/ayurveda/doshas` | **Guía de los Tres Doshas** | Explicación profunda de *Vata*, *Pitta* y *Kapha*: cualidades, señales de desequilibrio y orientaciones prácticas de estilo de vida y alimentación. |
| `/ayurveda/miel-y-medicina-viva` | **La Miel y los Elementos Vivos** | Desarrollo ampliado sobre la miel cruda sin refinar, aceites vegetales puros y materias botánicas nobles (usos tradicionales y precauciones). |
| `/boticario` | **Boticario Informativo** *(Índice)* | Enciclopedia botánica filtrable por propósito (digestión, descanso, inmunidad, piel/calma) — **100 % informativa, sin precios ni compra**. |
| `/boticario/{slug}` | **Ficha Botánica Individual** | Ficha de consulta por planta/preparación (ej. *jengibre*, *hinojo*, *ashwagandha*, *manzanilla*, *cúrcuma*, *sésamo*, *miel cruda*): perfil, propiedades tradicionales, cómo prepararla en casa y precauciones. |
| `/bienestar` | **Movimiento y Presencia** | Guías accesibles de respiración (*Pranayama*), movilidad suave, yoga restaurativo en casa y momentos de silencio. |
| `/glosario` | **Prontuario Rápido y Glosario** | Diccionario A–Z de conceptos clave (*Agni*, *Ama*, *Dinacharya*, *Dosha*, *Microbiota*, *Prakriti*, *Ritucharya*, *Vikriti*, etc.) con buscador instantáneo. |
| `/acerca` | **Quiénes Somos y Criterio Editorial** | Historia de Ukux Ulew, red colaborativa, metodología de curaduría informativa y aviso de responsabilidad en salud. |
| `/contacto` | **Contacto y Comunidad** | Canales de comunicación informativa, sugerencias de temas para el prontuario y avisos legales/privacidad (sin botón de reservas ni envíos). |

---

## 4. Plan de Modificación por Fases

> [!IMPORTANT]
> **Regla obligatoria de flujo en Git (Rama `newsite`):**
> - Todo el desarrollo del rediseño se debe trabajar sobre una nueva rama llamada **`newsite`**.
> - La rama `newsite` se debe **crear al inicio de la Fase 1** (`git checkout -b newsite`).
> - Al iniciar cada una de las fases siguientes (**Fase 1 a Fase 6**), se debe **verificar que la rama activa sea `newsite`** antes de realizar cualquier modificación.
> - **El merge quedará sujeto únicamente a solicitud explícita del usuario, nunca antes.** Ninguna fase debe fusionar `newsite` hacia `main` (u otra rama) de forma automática.

### Fase 0 — Preparación, Respaldo y Limpieza Base
**Objetivo:** Asegurar reversibilidad y retirar la capa comercial antes de construir la nueva arquitectura.

- [ ] **0.1 Respaldo en Git:** crear etiqueta de respaldo sobre el estado actual (ej. `v1-sitio-comercial`).
- [ ] **0.2 Desactivar Middleware de Intenciones:** cambiar `'enabled' => false` en `app/middleware/intent_config.php` y evaluar su eliminación definitiva de `app/router.php` y `app/layout.php`.
- [ ] **0.3 Limpiar carpetas de entrada legadas en `public/`:** retirar los stubs físicos de carpetas comerciales (`public/tienda/`, `public/servicios/`, `public/retiros/`, `public/reservar/`, `public/nutricion/planes/`, `public/nutricion/programas/`) dejando que `public/index.php` + `.htaccess` gestionen todo el enrutamiento limpio.
- [ ] **0.4 Inventario de contenido rescatable:** extraer los textos educativos valiosos que ya existen en `filosofia.php`, `nutricion.php`, `servicio-ayurveda.php`, `servicio-habitos.php` y `servicio-yoga.php` para reutilizarlos sin su envoltorio comercial.

**Entregable:** Repositorio respaldado, sin middleware comercial activo y con inventario de textos rescatados.

---

### Fase 1 — Nueva Arquitectura de Datos y Enrutamiento Editorial
**Objetivo:** Crear la rama `newsite` y reemplazar el catálogo de productos/retiros por una estructura de datos orientada a conocimiento y guías.

- [ ] **1.0 Crear y cambiar a la rama `newsite`:** ejecutar `git checkout -b newsite` al inicio de esta fase y confirmar que todos los cambios de aquí en adelante se realicen en `newsite`.

- [ ] **1.1 Modularizar los datos (`app/data/`):** dividir el antiguo `app/data.php` en archivos temáticos fáciles de mantener:
  - `app/data/brand.php` (identidad Ukux Ulew, metadatos editoriales, aviso de responsabilidad).
  - `app/data/navigation.php` (estructura del menú principal, submenús del prontuario y footer informativo).
  - `app/data/guides.php` (metadatos de todas las guías: título, resumen, categoría, tiempo de lectura, temas relacionados, imagen).
  - `app/data/botanicals.php` (fichas del Boticario Informativo: propiedades, uso tradicional, preparación casera, precauciones; sin precios ni SKU).
  - `app/data/glossary.php` (términos del glosario A–Z con definición clara y enlace a la guía donde se profundiza).
- [ ] **1.2 Reescribir `app/router.php`:**
  - Registrar todas las nuevas rutas estáticas del prontuario (`/salud/*`, `/nutricion/*`, `/ayurveda/*`, `/bienestar`, `/glosario`, `/acerca`, `/contacto`).
  - Registrar ruta dinámica `/boticario/([a-z0-9-]+)` apuntando a la nueva vista `app/views/boticario-ficha.php`.
  - Implementar un mapa de **redirecciones 301** para URLs antiguas (ej. `/tienda` → `/boticario`, `/servicios/ayurveda` → `/ayurveda`, `/servicios/habitos-rutinas` → `/salud/habitos-cotidianos`, `/servicios/yoga` → `/bienestar`, `/nutricion/planes` y `/nutricion/programas` → `/nutricion`, `/retiros` → `/filosofia`, `/reservar` → `/contacto`, `/quienes-somos` → `/acerca`).
  - Actualizar la página 404 para invitar a explorar el prontuario o el glosario (sin menciones a tienda ni consultas).

**Entregable:** Enrutador editorial completo con redirecciones 301 y capa de datos modularizada.

---

### Fase 2 — Rediseño del Layout Global y Sistema Visual de Lectura
**Objetivo:** Adaptar `app/layout.php` y los estilos CSS (en los 3 temas) para una experiencia de lectura serena, clara y tipo prontuario.

- [ ] **2.1 Nuevo Header en `app/layout.php`:**
  - Mantener el logo SVG y el selector de 3 temas (`Claro`, `Oscuro`, `Editorial`).
  - Renovar la navegación principal hacia los pilares informativos: **Salud**, **Nutrición**, **Ayurveda**, **Boticario**, **Bienestar**, **Filosofía**, **Glosario**.
  - Eliminar por completo: botón "Agendar Sesión", ícono de carrito (`cart-btn`), contador (`data-cart-count`) y `<aside id="cart-drawer">`.
  - Actualizar el menú móvil (`mobile-nav-drawer`) para reflejar el árbol informativo.
- [ ] **2.2 Nuevo Footer Informativo en `app/layout.php`:**
  - Reorganizar las 4 columnas: (1) Identidad y manifiesto breve, (2) Prontuario de Salud y Nutrición, (3) Saberes, Boticario y Glosario, (4) Filosofía, Criterio Editorial y Contacto.
  - Eliminar mención a "Precios en pesos mexicanos (MXN)" y "Envíos en México".
  - Incorporar un **Aviso de Carácter Informativo** visible y discreto (el contenido tiene fines educativos y de orientación general; no sustituye diagnóstico ni tratamiento médico profesional).
  - Evaluar si se conserva el botón flotante de WhatsApp solo como canal de consultas informativas o si se retira para priorizar una lectura sin distracciones.
- [ ] **2.3 Componentes Editoriales reutilizables en `app/layout.php` y `public/assets/css/styles.css`:**
  - `ux_breadcrumbs(array $items)` para orientación jerárquica en cada página.
  - `ux_related_guides(array $guideSlugs)` en sustitución de `ux_related_block()`.
  - `ux_health_disclaimer()` para fichas botánicas y guías de salud/nutrición.
  - Nuevos bloques CSS compatibles con `organico.css`, `nocturno.css` y `editorial.css`:
    - Contenedor de lectura cómoda (`max-width: 68ch`–`74ch`, interlineado amplio).
    - Tabla de contenidos lateral o superior (*Índice de esta guía*).
    - Cajas de orientación práctica (*"En la práctica diaria"*, *"Señales a observar"*, *"Precauciones"*).
    - Tablas comparativas responsivas (ej. tabla de Doshas, tabla de especias y estaciones).
    - Tarjetas de ficha botánica y tarjetas de glosario.

**Entregable:** Layout global limpio y biblioteca de componentes CSS editoriales verificada en los 3 temas.

---

### Fase 3 — Construcción de las Páginas Pilar del Prontuario
**Objetivo:** Crear y redactar las páginas principales y subpáginas de orientación al usuario.

- [ ] **3.1 Portada Editorial (`app/views/home.php`):**
  - Hero sereno presentando el propósito del sitio como prontuario de bienestar integral.
  - Bloque **"¿Por dónde empezar?"** con rutas de lectura según el interés del visitante (*Quiero mejorar mi digestión*, *Busco descansar mejor*, *Quiero entender el Ayurveda*, *Deseo crear rutinas sostenibles*).
  - Mosaico de los 5 pilares informativos (Salud, Nutrición, Ayurveda, Boticario, Movimiento y Calma).
  - Destacado de Filosofía ("Corazón de la Tierra") y acceso rápido al Glosario.
- [ ] **3.2 Filosofía y Raíz (`app/views/filosofia.php`):**
  - Conservar y depurar la narrativa actual (comunidad de +15 años, pureza ética, linaje de mujeres y hombres medicina, inspiración cultural), retirando botones hacia tienda y reservas y enlazando a las guías del prontuario.
- [ ] **3.3 Pilar Salud Integral (`salud.php` + 3 subpáginas):**
  - Hub `/salud` + guías detalladas de `/salud/ritmo-circadiano-y-descanso`, `/salud/sistema-nervioso-y-estres` y `/salud/habitos-cotidianos`.
- [ ] **3.4 Pilar Nutrición Consciente (`nutricion.php` + 3 subpáginas):**
  - Hub `/nutricion` + guías detalladas de `/nutricion/fuego-digestivo-y-microbiota`, `/nutricion/alimentacion-estacional` y `/nutricion/especias-y-cocina-viva`.
- [ ] **3.5 Pilar Sabiduría Ayurvédica (`ayurveda.php` + 2 subpáginas):**
  - Hub `/ayurveda` + `/ayurveda/doshas` (guía visual y comparativa de Vata, Pitta y Kapha) y `/ayurveda/miel-y-medicina-viva`.
- [ ] **3.6 Pilar Movimiento y Presencia (`bienestar.php`):**
  - Reconvertir el contenido educativo de yoga y respiración en secuencias orientativas, principios de pranayama básico y pausas activas para la vida diaria.

**Entregable:** Todas las páginas pilar y subguías navegables, con contenido coherente, interconectado y libre de lenguaje comercial.

---

### Fase 4 — Boticario Informativo, Glosario y Páginas Institucionales
**Objetivo:** Completar el prontuario con herramientas de referencia rápida.

- [ ] **4.1 Boticario Informativo (`boticario.php` y `boticario-ficha.php`):**
  - Índice con filtros por categoría (*Infusiones y Semillas*, *Raíces y Especias*, *Adaptógenos*, *Aceites y Cuidado Externo*, *Alimentos Medicina*).
  - Al menos 8 a 12 fichas botánicas iniciales (reaprovechando y ampliando el conocimiento de *Hinojo*, *Jengibre*, *Cardamomo*, *Cúrcuma*, *Ashwagandha*, *Manzanilla*, *Sésamo y Rosa*, *Ghee*, *Miel cruda*, *Cobre/Dinacharya*).
  - Estructura uniforme de cada ficha: *Qué es*, *Afinidad tradicional (Doshas/sistemas)*, *Cómo integrarlo en casa*, *Cuándo tener precaución* y *Guías relacionadas*.
- [ ] **4.2 Glosario y Prontuario Rápido (`glosario.php`):**
  - Índice alfabético A–Z con definiciones claras en lenguaje llano y enlaces cruzados a las páginas donde se profundiza cada concepto.
- [ ] **4.3 Acerca y Contacto (`acerca.php`, `contacto.php`):**
  - `acerca.php`: origen del proyecto, red colaborativa, cómo se investigan y redactan las guías, y aviso ético/médico.
  - `contacto.php`: correo/contacto para dudas generales o sugerencia de nuevos temas del prontuario, más sección de Aviso de Privacidad y Uso Informativo del Sitio.

**Entregable:** Boticario completo sin fines de venta, Glosario A–Z funcional y páginas institucionales actualizadas.

---

### Fase 5 — Interactividad Educativa en Cliente (JavaScript Ligero)
**Objetivo:** Mejorar la usabilidad del prontuario manteniendo cero dependencias externas.

- [ ] **5.1 Refactorizar `public/assets/js/app.js`:**
  - Eliminar toda la lógica de carrito (`CART_KEY`, `DEFAULT_CART`, `renderCart`, `addToCart`, cálculo de envío).
  - Conservar y pulir el selector de temas (`organico`, `nocturno`, `editorial`) y el drawer móvil.
- [ ] **5.2 Buscador y Filtros del Prontuario:**
  - Filtrado instantáneo en `/boticario` (por categoría y búsqueda por texto) y en `/glosario` (por letra y palabra clave).
  - Buscador ligero global (opcional en barra o modal simple) que consulte un índice JSON estático generado desde `app/data/guides.php` y `botanicals.php`.
- [ ] **5.3 Utilidades de Lectura:**
  - Resaltado automático del apartado activo en el índice de contenidos (*Table of Contents* con `IntersectionObserver`).
  - Indicador sutil de progreso de lectura en guías largas.
  - Acordeones accesibles para preguntas frecuentes informativas y secciones de precauciones.
  - *(Opcional)* Autoevaluación 100 % orientativa y local (sin enviar datos a servidor) para ayudar al lector a descubrir qué guía leer primero según sus intereses o ritmos actuales.

**Entregable:** `app.js` limpio y enfocado en búsqueda, filtrado y comodidad de lectura.

---

### Fase 6 — Calidad, SEO Informativo, Accesibilidad y Despliegue
**Objetivo:** Verificar que el sitio funcione impecablemente antes de publicar.

- [ ] **6.1 Auditoría "Cero Ventas":** búsqueda global en `app/` y `public/` para confirmar que no queden rastros de precios (`MXN`, `$`), carrito (`cart`), reservas (`/reservar`), envíos ni CTAs comerciales.
- [ ] **6.2 Pruebas Visuales y Responsivas:** validar todas las vistas en escritorio, tablet y móvil en los **3 temas** (`organico`, `nocturno`, `editorial`), verificando contraste de lectura (WCAG AA).
- [ ] **6.3 SEO Semántico y Metadatos:** revisar `<title>`, `<meta name="description">`, jerarquía de encabezados (`h1` único por página), atributos `alt` descriptivos, `sitemap.xml` actualizado y `robots.txt`.
- [ ] **6.4 Revisión de Redirecciones y Enlaces:** comprobar que no existan enlaces rotos y que las URLs antiguas redirijan correctamente con HTTP 301.
- [ ] **6.5 Limpieza de archivos obsoletos y cierre en `newsite`:** eliminar vistas/JS/CSS sin uso, limpiar registros de `app/storage/` si ya no se utilizan y dejar la rama `newsite` lista y verificada **en espera de instrucción explícita para hacer merge** (no fusionar antes de que se solicite).

**Entregable:** Sitio `ulew.com` rediseñado, verificado en la rama `newsite` y listo para merge cuando se solicite explícitamente.

---

## 5. Matriz de Reutilización de Activos Visuales

| Recurso actual (`public/assets/images/`) | Nuevo uso sugerido en el Prontuario |
|---|---|
| `hero-inicio.jpg` | Portada del Prontuario (`/`) |
| `filosofia-hero.jpg` | Portada de `/filosofia` |
| `filosofia-miel.jpg` | Guía `/ayurveda/miel-y-medicina-viva` y ficha de miel cruda |
| `hero-nutricion.jpg` | Hub `/nutricion` y `/nutricion/alimentacion-estacional` |
| `ayurveda-hero.jpg` | Hub `/ayurveda` y `/ayurveda/doshas` |
| `ayurveda-ritucharya.jpg` | Guía `/nutricion/alimentacion-estacional` |
| `habitos-hero.jpg` y `habitos-guia.jpg` | Hub `/salud` y `/salud/habitos-cotidianos` |
| `yoga-hero.jpg` y `yoga-espacio.jpg` | Guía `/bienestar` (Movimiento y Presencia) |
| `tienda-infusion-agni.jpg`, `tienda-ashwagandha.jpg`, `tienda-abhyanga.jpg`, `tienda-ghee.jpg`, `tienda-kit-dinacharya.jpg` | Fotografías editoriales para fichas del `/boticario` *(renombrables opcionalmente sin el prefijo `tienda-`)* |
| `quienes-hero.jpg`, `quienes-espacio.jpg` | Página `/acerca` |
| `contacto-recepcion.jpg` | Página `/contacto` |

*Activos recomendados a crear/agregar más adelante:* diagramas SVG ligeros del ciclo circadiano (24 h), esquema visual de los 3 Doshas (elementos) y rueda de estaciones (*Ritucharya*).

---

## 6. Lineamientos Editoriales y Éticos del Prontuario

1. **Tono de voz:** sereno, respetuoso, claro, cercano y riguroso; evita dogmas, culpas alimentarias o promesas milagrosas.
2. **Puente tradición + criterio actual:** explicar con claridad qué proviene del saber tradicional/ayurvédico y qué respalda la evidencia contemporánea de salud y nutrición.
3. **Orientación práctica:** cada guía debe cerrar con 3 a 5 acciones sencillas aplicables en casa sin necesidad de comprar productos específicos.
4. **Transparencia en salud:** incluir de forma consistente una nota clara indicando que el prontuario tiene propósito estrictamente informativo y educativo, y no reemplaza la valoración de profesionales de la salud.

---

## 7. Resumen de Prioridad de Ejecución

| Orden | Fase | Impacto | Dependencia |
|---|---|---|---|
| 1 | **Fase 0:** Respaldo y limpieza comercial | Alto | Ninguna |
| 2 | **Fase 1:** Datos modulares y nuevo `router.php` | Alto | Fase 0 |
| 3 | **Fase 2:** Layout global y estilos de lectura | Alto | Fase 1 |
| 4 | **Fase 3:** Páginas pilar (Home, Salud, Nutrición, Ayurveda, Bienestar) | Muy Alto | Fase 2 |
| 5 | **Fase 4:** Boticario informativo, Glosario, Acerca y Contacto | Alto | Fase 2 |
| 6 | **Fase 5:** Interactividad de lectura, filtros y buscador | Medio | Fases 3 y 4 |
| 7 | **Fase 6:** Auditoría cero ventas, QA, SEO y publicación | Alto | Todas |
