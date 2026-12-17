<?php
$apkFile = dirname(__DIR__, 2) . '/ukuxulew.apk';
$apkExists = is_file($apkFile);
$apkSizeMb = $apkExists ? number_format(filesize($apkFile) / 1048576, 1) . ' MB' : 'APK Android';

ux_header(
    'App Android Ukux Ulew — Prontuario Offline y Ritmos Cotidianos',
    'Descarga la aplicación móvil Ukux Ulew (Corazón de la Tierra) para Android. Herramienta offline, privada y sin cuentas para consultar el boticario, registrar tu digestión y cuidar tus ritmos diarios.',
    'aplicacion'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'App Android Ukux Ulew'],
    ]); ?>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Aplicación Android &bull; 100% Offline</span>
        <h1 class="display-title">Ukux Ulew <em>en tu bolsillo</em></h1>
        <p class="lead">
          La aplicación móvil de <strong>Ukux Ulew (Corazón de la Tierra)</strong> lleva el prontuario de salud integral, nutrición consciente y Ayurveda a tu teléfono Android. Funciona completamente sin internet, sin cuentas de usuario y con privacidad absoluta.
        </p>
        <div class="hero-actions">
          <?php if ($apkExists): ?>
          <a href="<?= htmlspecialchars(ux_url('/descargar-app')) ?>" class="btn btn-primary" download="ukuxulew.apk">
            Descargar APK (<?= htmlspecialchars($apkSizeMb) ?>)
          </a>
          <?php else: ?>
          <span class="btn btn-outline">Archivo APK en preparación</span>
          <?php endif; ?>
          <a href="#como-instalar" class="btn btn-outline">Cómo instalar en Android</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/habitos-guia.jpg')) ?>" alt="Aplicación móvil Ukux Ulew para Android">
        </div>
        <div class="floating-note">
          <div class="note-label">Privacidad Local-First</div>
          <p>Sin login, sin servidores externos, sin anuncios y sin rachas punitivas. Tus registros jamás salen de tu dispositivo.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ¿Qué es y para qué sirve? -->
<section id="que-es" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">01 / Propósito y Filosofía</span>
      <h2 class="section-title">¿Para qué sirve <em>esta aplicación</em>?</h2>
      <p class="lead">
        Ukux Ulew está diseñada como una guía serena de bolsillo para observar tus ritmos diarios, consultar plantas y especias al instante y sostener hábitos cotidianos sin presión ni ruido digital.
      </p>
    </div>

    <div class="grid-3">
      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" /></svg>
        </div>
        <h3>Privacidad radical y Offline</h3>
        <p>No pide correo, registro ni conexión a internet. Toda la información se guarda localmente en tu teléfono, con opción para exportar un respaldo en JSON o borrar tus datos cuando quieras.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg>
        </div>
        <h3>Libre de dogmas y culpa</h3>
        <p>Sin rachas punitivas (<em>streaks</em>), contadores obsesivos de calorías ni alertas agresivas. Si dejas de abrirla por semanas, simplemente te recibe en el momento presente.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" /><path d="M9 4v16M9 10h12" /></svg>
        </div>
        <h3>Estética editorial serena</h3>
        <p>Pensada como un libro o revista impresa de bienestar. Incluye tres modos de lectura (<em>Editorial</em> por defecto, <em>Claro</em> y <em>Oscuro</em>) y búsqueda global instantánea sin internet.</p>
      </article>
    </div>
  </div>
</section>

<!-- ¿Qué contiene la app? -->
<section id="contenido" class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">02 / Herramientas Integradas</span>
      <h2 class="section-title">¿Qué contiene <em>Ukux Ulew</em>?</h2>
      <p class="lead">Seis módulos prácticos integrados bajo una misma interfaz tranquila y directa para el día a día.</p>
    </div>

    <div class="grid-3">
      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
        </div>
        <h3>Calculadora de Ritmos (Dinacharya)</h3>
        <p>A partir de tu hora de despertar, nivel de actividad y estación, traza una línea de tiempo realista con ventanas de luz natural, pico digestivo (<em>Agni</em>), cena ligera y descanso.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" /></svg>
        </div>
        <h3>Hidratación y Temporizador</h3>
        <p>Calcula una guía flexible de líquidos según tu clima y movimiento, e incluye un dosificador de infusiones y decocciones con temporizador minimalista y vibración suave.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg>
        </div>
        <h3>Bitácora de Agni</h3>
        <p>Registro breve (en menos de 10 segundos) de cómo te sientes tras comer, calidad de descanso y notas del día, con un resumen semanal neutro de patrones locales.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg>
        </div>
        <h3>Orientador de Estado Actual</h3>
        <p>Cuestionario de 4 preguntas sobre digestión, temperatura, ritmo mental y descanso. Sin encasillarte en etiquetas fijas, sugiere 1 ajuste alimentario, 1 planta y 1 pausa.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7" /><circle cx="12" cy="12" r="3" /></svg>
        </div>
        <h3>Guía de Pausa y Pranayama</h3>
        <p>Círculo orgánico animado con vibración sutil opcional para practicar con ojos cerrados en tres ritmos: <em>Calma</em> (4-7-8), <em>Equilibrio</em> (5.5s) y <em>Pausa laboral</em> (4-4-4-4).</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg>
        </div>
        <h3>Boticario y Glosario A–Z Offline</h3>
        <p>Fichas de plantas, especias y materias nobles (jengibre, hinojo, cúrcuma, manzanilla, ghee, miel cruda) con preparaciones caseras, buscador y precauciones de uso.</p>
      </article>
    </div>
  </div>
</section>

<!-- Guía de Instalación APK en Android -->
<section id="como-instalar" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">03 / Guía Paso a Paso</span>
      <h2 class="section-title">Cómo instalarla en tu <em>dispositivo Android</em></h2>
      <p class="lead">
        Al descargarse directamente desde nuestro sitio y no desde Google Play Store, Android te pedirá una confirmación única de seguridad para instalar el archivo <code>ukuxulew.apk</code>.
      </p>
    </div>

    <div class="timeline-list">
      <article class="card timeline-item">
        <div class="timeline-time">Paso 01</div>
        <div>
          <h3>Descarga el archivo APK</h3>
          <p>Desde tu teléfono Android, toca el botón <strong>Descargar APK</strong> en esta página. Espera a que termine la descarga de <code>ukuxulew.apk</code> (<?= htmlspecialchars($apkSizeMb) ?>).</p>
        </div>
      </article>

      <article class="card timeline-item">
        <div class="timeline-time">Paso 02</div>
        <div>
          <h3>Abre el archivo descargado</h3>
          <p>Toca la notificación de descarga completada en la parte superior de tu pantalla o abre la aplicación <strong>Archivos</strong> (o <em>Descargas</em>) de tu teléfono y selecciona <code>ukuxulew.apk</code>.</p>
        </div>
      </article>

      <article class="card timeline-item">
        <div class="timeline-time">Paso 03</div>
        <div>
          <h3>Autoriza la instalación desde tu navegador</h3>
          <p>Android mostrará un mensaje indicando que, por seguridad, tu navegador (por ejemplo Chrome) o gestor de archivos no tiene permiso para instalar aplicaciones desconocidas. Toca <strong>Configuración</strong> y activa la opción <strong>Permitir desde esta fuente</strong>.</p>
        </div>
      </article>

      <article class="card timeline-item">
        <div class="timeline-time">Paso 04</div>
        <div>
          <h3>Confirma la instalación</h3>
          <p>Regresa un paso atrás y pulsa <strong>Instalar</strong>. Si Google Play Protect muestra un aviso consultando sobre una app externa, elige <strong>Instalar de todas formas</strong>.</p>
        </div>
      </article>

      <article class="card timeline-item">
        <div class="timeline-time">Paso 05</div>
        <div>
          <h3>Abre Ukux Ulew y úsala sin conexión</h3>
          <p>Una vez instalada, encontrarás el ícono de Ukux Ulew en tu pantalla de inicio. No necesitas crear cuenta ni estar conectado a internet para utilizar todas sus herramientas.</p>
        </div>
      </article>
    </div>

    <div class="ux-callout ux-callout--observe" style="max-width: 820px; margin: 2rem auto 0;">
      <div class="ux-callout-title">Recomendación de seguridad</div>
      <p>
        Descarga el archivo únicamente desde este sitio oficial de Ukux Ulew. Cuando termines de instalar la aplicación, puedes volver a <em>Ajustes &gt; Aplicaciones &gt; Instalar aplicaciones desconocidas</em> y desactivar el permiso de tu navegador si así lo prefieres.
      </p>
    </div>

    <div style="margin-top:20px;" class="btn-group btn-group-center mt-lg">
      <?php if ($apkExists): ?>
      <a href="<?= htmlspecialchars(ux_url('/descargar-app')) ?>" class="btn btn-primary" download="ukuxulew.apk">
        Descargar ukuxulew.apk (<?= htmlspecialchars($apkSizeMb) ?>)
      </a>
      <?php endif; ?>
      <a href="<?= htmlspecialchars(ux_url('/acerca')) ?>" class="btn btn-outline">Conocer el Criterio Editorial</a>
    </div>

    <div style="max-width: 820px; margin: 2rem auto 0;">
      <?php ux_health_disclaimer('full'); ?>
    </div>
  </div>
</section>

<?php
ux_related_guides(['habitos-cotidianos', 'ritmo-circadiano-y-descanso', 'filosofia'], 'section-main');
ux_footer('aplicacion');
