# Hito de Lanzamiento Temprano — Middleware de Captura de Intenciones (Ukux Ulew)

> **Estado del hito:** Activo (`enabled => true`)  
> **Fecha de implementación:** 2026-12-03  
> **Propósito:** Permitir publicar el sitio web de **Ukux Ulew** de inmediato sin eliminar ninguna pantalla, formulario ni componente del concepto actual, interceptando todas las acciones con intención comercial o de contacto para solicitar **únicamente el teléfono celular**, registrar la intención en el servidor y redirigir a la pantalla de confirmación (`/confirmacion`) con el mensaje:  
> **«Uno de nuestros representantes se pondrá en contacto contigo».**

---

## 1. Arquitectura General del Middleware

El middleware opera en dos capas coordinadas, controladas desde **un solo archivo de configuración** (`app/middleware/intent_config.php`), sin modificar ni borrar los formularios ni las lógicas definitivas de `app.js` o de las vistas:

```text
Usuario hace clic en CTA / Botón de Compra / Reserva / Formulario
        │
        ▼
[Middleware Cliente: intent-middleware.js (fase capture: true)]
   ├── Registra evento pasivo (stage: intent_opened) -> POST /api/intencion
   └── Abre Modal de captura rápida (solo teléfono celular)
        │   (o en /reservar, /contacto y footer muestra formulario inline de solo celular)
        ▼
Usuario ingresa teléfono celular (10–15 dígitos) y envía
        │
        ▼
[Middleware Servidor: app/middleware/intent_middleware.php -> POST /api/intencion]
   ├── Valida y normaliza teléfono celular
   ├── Genera folio único (ej. UX-20261203-24F2)
   ├── Guarda lead + contexto completo en app/storage/ (JSONL + CSV Excel)
   └── Responde con redirección a /confirmacion?folio=UX-...
        │
        ▼
[Pantalla de Confirmación: app/views/confirmacion.php -> GET /confirmacion]
   └── Muestra: «Uno de nuestros representantes se pondrá en contacto contigo»
       + folio de seguimiento + interés registrado + celular enmascarado.
```

### Principios de diseño aplicados
- **Cero eliminación de vistas existentes:** Los formularios completos de `/reservar` (`#unified-reserve-form`), `/contacto` (`#contact-form`) y la suscripción de correo del footer (`.newsletter-form`), así como el carrito en `app.js`, permanecen íntegros en el código.
- **Compatibilidad multi-tema:** Los estilos en `public/assets/css/intent-middleware.css` utilizan exclusivamente las variables CSS del sistema de diseño, por lo que el modal y `/confirmacion` se adaptan automáticamente a los 3 temas (*Orgánico Cálido*, *Santuario Nocturno* y *Editorial Tierra & Cal*).
- **Reversibilidad granular:** Se puede apagar globalmente en 1 línea, o desactivar gradualmente **página por página** (`routes`) y **acción por acción** (`scopes`).

---

## 2. Inventario Exacto de Cambios de Este Hito

### 2.1 Archivos nuevos creados

| Archivo | Función en el hito | Acción al retirar el hito |
| :--- | :--- | :--- |
| `app/middleware/intent_config.php` | Interruptor maestro (`enabled`), lista de `scopes`, lista de `routes` por página y configuración de notificaciones por correo (`notifications.email`). | Eliminar archivo |
| `app/middleware/intent_middleware.php` | Lógica PHP del middleware: validación de rutas/scopes, endpoint `POST /api/intencion`, persistencia JSON/JSONL/CSV, búsqueda por folio y helper `ux_mw_render_phone_capture_form()`. | Eliminar archivo |
| `app/middleware/notifiers.php` | Servicio de notificaciones por correo en tiempo real (SMTP TLS/SSL, Resend o Brevo) enviado en segundo plano con `fastcgi_finish_request()`. | Eliminar archivo |
| `app/middleware/secrets.local.php` | Credenciales SMTP privadas (`ukux@ulew.mx`), excluido de Git en `.gitignore`. | Eliminar archivo |
| `app/middleware/test_email.php` | Utilidad CLI para probar entregas de correo (`php app/middleware/test_email.php`). | Eliminar archivo |
| `app/views/confirmacion.php` | Pantalla `/confirmacion` con el mensaje «Uno de nuestros representantes se pondrá en contacto contigo» y resumen del folio. | Eliminar o reutilizar como confirmación final |
| `app/storage/.gitkeep` | Directorio fuera de `/public` donde se almacenan los registros de leads y eventos. | Conservar datos históricos / respaldar antes de limpiar |
| `app/storage/registros_footer.json` | Archivo JSON con los registros del formulario del pie de página (celular o correo). | Respaldar datos antes de retirar |
| `public/assets/css/intent-middleware.css` | Estilos del modal, formulario inline y pantalla `/confirmacion` (compatibles con los 3 temas). | Eliminar archivo |
| `public/assets/js/intent-middleware.js` | Interceptor en fase de captura (`capture: true`) que se ejecuta antes de `app.js`. | Eliminar archivo |
| `HITO-LANZAMIENTO-MIDDLEWARE.md` | Este documento de control, trazabilidad y migración gradual. | Archivar al concluir la migración |

### 2.2 Archivos existentes modificados (hooks reversibles)

| Archivo modificado | Qué se agregó exactamente | Cómo revertirlo |
| :--- | :--- | :--- |
| `app/router.php` | Se agregó `require_once __DIR__ . '/middleware/intent_middleware.php';` y la llamada `if (ux_mw_handle_request($path)) { return; }` antes del ruteo estático. | Eliminar esas 4 líneas. |
| `app/layout.php` | 1) En `ux_header()`: carga condicional de `/assets/css/intent-middleware.css`.<br>2) En `ux_footer()`: bloque `if (ux_mw_scope_enabled('form_newsletter'))` para mostrar el registro con celular en el footer (el `<form>` original de email quedó intacto en el `else`).<br>3) Antes de `app.js`: inyección condicional de `window.UX_INTENT_MIDDLEWARE` y carga de `/assets/js/intent-middleware.js`. | Quitar los 3 bloques condicionales `ux_mw_*` y dejar únicamente la rama `else` del footer. |
| `app/views/reservar.php` | Dentro de `.contact-form-card`, se envolvió el formulario original `#unified-reserve-form` en un `if (ux_mw_scope_enabled('form_reservar', '/reservar')) ... else ...`. El formulario completo original **no fue borrado**. | Eliminar el `if` / `ux_mw_render_phone_capture_form(...)` y dejar el contenido del `else`. |
| `app/views/contacto.php` | Dentro de `.contact-form-card`, se envolvió el formulario original `#contact-form` en un `if (ux_mw_scope_enabled('form_contacto', '/contacto')) ... else ...`. El formulario completo original **no fue borrado**. | Eliminar el `if` / `ux_mw_render_phone_capture_form(...)` y dejar el contenido del `else`. |
| `.gitignore` | Se agregaron `app/storage/*.jsonl` y `app/storage/*.csv` para evitar subir teléfonos de usuarios al repositorio Git. | Conservar o retirar si ya no se usa `app/storage/`. |

---

## 3. Mapa Completo de Páginas y Acciones Interceptadas (Migración 1 a 1)

Utiliza esta matriz para ir verificando y migrando cada página de forma ordenada conforme se construya el backend definitivo (pagos, agenda, CRM, envíos, etc.).

### 3.1 Componentes Globales (presentes en TODAS las páginas vía `app/layout.php`)

| Componente | Ubicación en código | Acción del usuario interceptada | Scope que lo controla | Migrado |
| :--- | :--- | :--- | :--- | :---: |
| Navbar Desktop CTA | `app/layout.php` (`a[href="/reservar"]`) | Botón **«Agendar Consulta»** en cabecera sticky | `action_reservar_links` | [ ] |
| Menú Móvil Drawer CTA | `app/layout.php` (`#mobile-nav-drawer`) | Botón **«Agendar Consulta»** en drawer móvil | `action_reservar_links` | [ ] |
| Carrito Drawer Checkout | `app/layout.php` (`#cart-drawer`, `a[href="/reservar?modo=pedido"]`) | Botón **«Ir al Checkout Unificado»** (envía el resumen del carrito en `cart_summary`) | `action_reservar_links` | [ ] |
| Footer · Registro / Newsletter | `app/layout.php` (`.newsletter-form`) | Formulario del footer: acepta **celular (10 dígitos) o correo electrónico** y guarda directo en `app/storage/registros_footer.json` | `form_newsletter` | [ ] |
| Footer · Contacto WhatsApp | `app/layout.php` (`a[href*="wa.me"]`) | Enlace de teléfono WhatsApp e icono social de WhatsApp | `action_whatsapp_cta` | [ ] |
| Botón Flotante WhatsApp (`5584628220`) | `app/layout.php` (`.whatsapp-float-btn`, `data-mw-direct-whatsapp="1"`) | Botón en esquina inferior derecha: registra clic pasivo (`whatsapp_directo`) en `intenciones_eventos.jsonl` y abre chat directo a `5584628220` | `log_passive_events` | [ ] |
| Bloque Cross-Linking (`ux_related_block`) | `app/layout.php` (`[data-add-cart]`) | Botones **«Añadir»** de productos relacionados (reutilizado en 6 vistas de servicios/nutrición) | `action_add_cart` | [ ] |

---

### 3.2 Relación Página por Página (Todas las rutas del sitio)

| # | Ruta / URL | Vista (`app/views/...`) | Acciones / Formularios interceptados en esta página | Scopes aplicados | Clave en `routes` (`intent_config.php`) | Migrado |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| 1 | `/` | `home.php` | • Hero CTA **«Agendar Consulta»** (`/reservar?servicio=Consulta+Nutricional+Inicial`)<br>• 3 botones **«Añadir»** en Selección de Tienda Botánica (`[data-add-cart]`)<br>• Retiro destacado **«Reservar plaza»** (`/reservar?servicio=Silencio...`)<br>• CTA final **«Agendar Consulta Inicial»**<br>• Globales (Navbar, Carrito, Footer) | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter`<br>`action_whatsapp_cta` | `'/'` | [ ] |
| 2 | `/nutricion` | `nutricion.php` | • Tarjeta Planes 1 a 1: **«Agendar ahora»**<br>• Tarjeta Programas Detox: **«Inscribirme»**<br>• Sección casos: **«Hablar sobre mi caso»**<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter` | `'/nutricion'` | [ ] |
| 3 | `/nutricion/planes` | `nutricion-planes.php` | • **«Reservar Consulta»** (Consulta Inicial $1,950)<br>• **«Reservar Programa Raíz»** (12 Semanas $7,800)<br>• **«Agendar Seguimiento»** ($1,650)<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter` | `'/nutricion/planes'` | [ ] |
| 4 | `/nutricion/programas` | `nutricion-programas.php` | • **«Inscribirme al Detox»** (Kitchari 14 Días)<br>• **«Reservar Protocolo»** (Reinicio Digestivo 6 Semanas)<br>• **«Reservar Programa»** (Equilibrio Hormonal 8 Semanas)<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter` | `'/nutricion/programas'` | [ ] |
| 5 | `/servicios` | `servicios.php` | • Bloque `ux_related_block`: 2 botones **«Añadir»** (`kit-ritual-dinacharya`, `elixir-adaptogeno-ashwagandha`)<br>• Globales (Navbar, Carrito, Footer) | `action_add_cart`<br>`action_reservar_links`<br>`form_newsletter` | `'/servicios'` | [ ] |
| 6 | `/servicios/ayurveda` | `servicio-ayurveda.php` | • Hero **«Agendar Consulta Ayurvédica»**<br>• **«Reservar Sesión»** (Consulta Constitucional)<br>• **«Reservar Terapia»** (Abhyanga & Shirodhara)<br>• **«Reservar Protocolo»** (Ritucharya)<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter` | `'/servicios/ayurveda'` | [ ] |
| 7 | `/servicios/yoga` | `servicio-yoga.php` | • Hero **«Reservar Clase de Prueba»**<br>• **«Reservar Clase»** (Clase Suelta $380)<br>• **«Unirme a la Membresía»** (Ukux Ilimitada $1,850/mes)<br>• **«Adquirir Bono»** (Bono 8 Clases $2,600)<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_add_cart`<br>`form_newsletter` | `'/servicios/yoga'` | [ ] |
| 8 | `/servicios/habitos-rutinas` | `servicio-habitos.php` | • Hero **«Diseñar Mi Rutina»**<br>• **«Agendar Auditoría»** ($1,750)<br>• **«Inscribirme»** (21 Días Dinacharya $2,650)<br>• **«Solicitar Mentoring»** ($4,900)<br>• **«Descargar Guía Gratuita»** (`[data-download-guide]`)<br>• Bloque `ux_related_block`: 2 botones **«Añadir»**<br>• Globales | `action_reservar_links`<br>`action_download_guide`<br>`action_add_cart`<br>`form_newsletter` | `'/servicios/habitos-rutinas'` | [ ] |
| 9 | `/retiros` | `retiros.php` | • Hero **«Apartar Plaza»** (`/reservar?servicio=Silencio...`)<br>• Globales (Navbar, Carrito, Footer) | `action_reservar_links`<br>`form_newsletter` | `'/retiros'` | [ ] |
| 10 | `/retiros/{slug}` *(3 ediciones)* | `retiro-detalle.php` | • Hero **«Reservar mi plaza»**<br>• Hero **«Pedir dossier por WhatsApp»** (`wa.me` con texto del retiro)<br>• Tarjeta lateral **«Ir a Reserva & Checkout»**<br>• Globales<br>*(Slugs: `silencio-y-tierra-valle-de-bravo`, `agua-y-raiz-oaxaca`, `solsticio-de-calma-tepoztlan`)* | `action_reservar_links`<br>`action_whatsapp_cta`<br>`form_newsletter` | `'/retiros/*'` | [ ] |
| 11 | `/tienda` | `tienda.php` | • 6 botones **«Añadir al carrito»** del catálogo completo (`[data-add-cart]`)<br>• Botón **«Añadir Suscripción · $980 MXN/mes»** (Ritual Mensual Ukux Ulew)<br>• Globales | `action_add_cart`<br>`action_reservar_links`<br>`form_newsletter` | `'/tienda'` | [ ] |
| 12 | `/tienda/{slug}` *(6 productos)* | `producto-detalle.php` | • Botón **«Añadir al carrito»** con selector de cantidad `#product-qty` (`[data-add-cart][data-use-qty]`)<br>• Botón **«Comprar ahora»** (`/reservar?modo=pedido`)<br>• Globales<br>*(Slugs: `infusion-digestiva-agni`, `elixir-adaptogeno-ashwagandha`, `aceite-corporal-abhyanga`, `ghee-artesanal-ecologico`, `kit-ritual-dinacharya`, `guia-editorial-nutricion-estacional`)* | `action_add_cart`<br>`action_reservar_links`<br>`form_newsletter` | `'/tienda/*'` | [ ] |
| 13 | `/quienes-somos` | `quienes-somos.php` | • Hero **«Agendar Consulta»** (`/reservar`)<br>• Globales (Navbar, Carrito, Footer) | `action_reservar_links`<br>`form_newsletter` | `'/quienes-somos'` | [ ] |
| 14 | `/contacto` | `contacto.php` | • **Formulario de Contacto** (`#contact-form` sustituido condicionalmente por formulario inline de solo celular)<br>• Enlace **«WhatsApp Directo — Abrir chat»** (`wa.me`)<br>• Globales | `form_contacto`<br>`action_whatsapp_cta`<br>`action_reservar_links`<br>`form_newsletter` | `'/contacto'` | [ ] |
| 15 | `/reservar` | `reservar.php` | • **Formulario Unificado de Agenda & Checkout** (`#unified-reserve-form` sustituido condicionalmente por formulario inline de solo celular que conserva `?servicio=` o `?modo=pedido` y el resumen del carrito)<br>• Enlace **«¿Prefieres reservar por WhatsApp?»**<br>• Globales | `form_reservar`<br>`action_whatsapp_cta`<br>`form_newsletter` | `'/reservar'` | [ ] |

---

## 4. Dónde y Qué Datos Registra el Middleware

Todos los registros se guardan de forma segura en **`app/storage/`** (fuera del `DocumentRoot` público `public/` y excluidos de Git en `.gitignore`):

1. **`app/storage/registros_footer.json`** — Archivo JSON (arreglo estructurado con formato legible) exclusivo para los registros del formulario del pie de página (acepta **celular a 10 dígitos o correo electrónico**), guardando `folio`, `timestamp_utc`, `tipo_contacto` (`telefono` | `email`), `valor`, `valor_original`, `valor_enmascarado`, `source_path`, `theme`, `ip` y `user_agent`.
2. **`app/storage/intenciones_leads.jsonl`** — Registro maestro en formato JSON Lines (1 línea por lead confirmado):
   - `folio`: Identificador único (`UX-YYYYMMDD-XXXX`).
   - `timestamp_utc`: Fecha y hora ISO-8601 UTC.
   - `telefono_raw`, `telefono_norm`, `telefono_mask`: Celular capturado, solo dígitos y versión enmascarada.
   - `scope` e `intent_type`: Qué flujo lo originó (`producto`, `reserva`, `pedido_tienda`, `contacto`, `newsletter`, `recurso_gratuito`, `whatsapp`).
   - `item_id`, `item_name`, `item_price`, `item_qty`: Producto, consulta, plan o retiro exacto.
   - `source_path`, `target_url`, `action_label`, `cart_summary`, `theme`, `referer`, `ip`, `user_agent`.
2. **`app/storage/intenciones_leads.csv`** — Mismo registro en CSV con BOM UTF-8 listo para abrir en Excel o Google Sheets por el equipo comercial.
3. **`app/storage/intenciones_eventos.jsonl`** — Bitácora completa de **todas las interacciones** (incluye eventos `intent_opened` cuando el usuario hace clic en un botón con intención aunque cierre el modal sin enviar celular, más los `submit_phone`).

> **Permisos en servidor:** El directorio `app/storage/` tiene permisos `2775` (`manuelaguado:www-data`) para que PHP-FPM (`www-data`) pueda escribir con bloqueo seguro (`LOCK_EX`).

---

## 5. Cómo Revertir o Migrar Paso a Paso

### Nivel 1 · Apagado global instantáneo (1 línea)
Para restaurar inmediatamente el comportamiento original de todo el sitio sin borrar código:

1. Abrir `app/middleware/intent_config.php`.
2. Cambiar `'enabled' => true` por:
   ```php
   'enabled' => false,
   ```
Con esto, todas las vistas vuelven automáticamente a sus formularios completos originales (`#unified-reserve-form`, `#contact-form`, newsletter por email, carrito y navegación directa a `/reservar`).

### Nivel 2 · Migración gradual (página por página o flujo por flujo)
Recomendado cuando vayan concluyendo módulos específicos del sitio:

- **Ejemplo A — Ya está listo el backend real de `/contacto`:**
  En `app/middleware/intent_config.php`, cambiar solo:
  ```php
  'scopes' => [
      'form_contacto' => false,
      // ...el resto sigue en true
  ],
  ```
  *(O poner `'/contacto' => false` en `'routes'` para liberar toda la página `/contacto`).*

- **Ejemplo B — Ya está lista la pasarela de pagos de la Tienda Botánica (`/tienda` y `/tienda/*`):**
  1. Cambiar `'action_add_cart' => false` en `'scopes'`.
  2. Cambiar `'/tienda' => false` y `'/tienda/*' => false` en `'routes'`.
  3. Marcar como `[x]` las filas `#11` y `#12` en la tabla de la Sección 3.2.

- **Ejemplo C — Ya está lista la agenda en línea de Nutrición y Servicios:**
  1. Ir cambiando a `false` en `'routes'`: `'/nutricion'`, `'/nutricion/planes'`, `'/nutricion/programas'`, `'/servicios/ayurveda'`, `'/servicios/yoga'`, `'/servicios/habitos-rutinas'` y `'/reservar'`.
  2. Cambiar `'form_reservar' => false` y `'action_reservar_links' => false`.

### Nivel 3 · Eliminación definitiva del middleware (cuando el sitio esté 100% completo)
Una vez migradas las 15 rutas de la Sección 3.2:

1. Respaldar los archivos de leads en `app/storage/` (`intenciones_leads.csv`, `intenciones_leads.jsonl`, `intenciones_eventos.jsonl`).
2. Retirar los hooks condicionales de los 4 archivos existentes indicados en la **Sección 2.2** (`app/router.php`, `app/layout.php`, `app/views/reservar.php`, `app/views/contacto.php`).
3. Eliminar los archivos exclusivos del hito listados en la **Sección 2.1**:
   - `app/middleware/`
   - `app/views/confirmacion.php` *(solo si no se reutiliza como pantalla final)*
   - `public/assets/css/intent-middleware.css`
   - `public/assets/js/intent-middleware.js`
4. Ejecutar verificación de sintaxis (`php -l`) y probar cada formulario definitivo.
