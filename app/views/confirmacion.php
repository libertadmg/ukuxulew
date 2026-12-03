<?php
/**
 * Ukux Ulew — Pantalla de Confirmación del Middleware de Captura de Intenciones
 * Ruta: /confirmacion
 *
 * Muestra la confirmación tras capturar el teléfono celular del usuario:
 * "Uno de nuestros representantes se pondrá en contacto contigo"
 */

/** @var array|null $lead */
/** @var string $folio */

ux_header(
    'Solicitud Recibida — Ukux Ulew',
    'Hemos registrado tu teléfono celular. Uno de nuestros representantes de Ukux Ulew se pondrá en contacto contigo muy pronto.',
    'confirmacion'
);

$itemName     = $lead['item_name'] ?? '';
$phoneMask    = $lead['telefono_mask'] ?? '';
$contactLabel = (($lead['contacto_tipo'] ?? 'telefono') === 'email') ? 'Correo electrónico' : 'Teléfono celular';
$sourcePath   = $lead['source_path'] ?? '/';
if (!str_starts_with($sourcePath, '/')) {
    $sourcePath = '/';
}
?>

<section class="section section-main">
  <div class="container">
    <div class="card mw-confirm-card">
      <div class="mw-confirm-icon" aria-hidden="true">
        <svg class="icon icon-lg" viewBox="0 0 24 24">
          <path d="M5 13l4 4L19 7" />
        </svg>
      </div>

      <span class="eyebrow eyebrow-center">Solicitud Registrada · Ukux Ulew</span>
      <h1 class="display-title mw-confirm-title">Uno de nuestros representantes se pondrá en <em>contacto contigo</em></h1>
      <p class="lead lead-center">
        Gracias por tu interés en Ukux Ulew. Hemos registrado tu teléfono celular y tu intención para brindarte atención personal y acompañarte en el siguiente paso.
      </p>

      <?php if ($lead !== null): ?>
      <div class="mw-confirm-summary">
        <div class="mw-confirm-row">
          <span>Folio de seguimiento</span>
          <strong><?= htmlspecialchars($lead['folio']) ?></strong>
        </div>
        <?php if ($itemName !== ''): ?>
        <div class="mw-confirm-row">
          <span>Interés registrado</span>
          <strong><?= htmlspecialchars($itemName) ?></strong>
        </div>
        <?php endif; ?>
        <?php if ($phoneMask !== ''): ?>
        <div class="mw-confirm-row">
          <span><?= htmlspecialchars($contactLabel) ?></span>
          <strong><?= htmlspecialchars($phoneMask) ?></strong>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <div class="btn-group btn-group-center mt-md">
        <a href="<?= htmlspecialchars(ux_url($sourcePath)) ?>" class="btn btn-primary">Volver donde estaba</a>
        <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="btn btn-outline">Ir al Inicio</a>
        <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="btn btn-outline">Explorar Tienda</a>
      </div>

      <p class="meta-note mt-sm">
        Horario de atención personal: <?= htmlspecialchars(UX_BRAND['hours']) ?> &bull; <?= htmlspecialchars(UX_BRAND['address']) ?>
      </p>
    </div>
  </div>
</section>

<?php ux_footer('confirmacion'); ?>
