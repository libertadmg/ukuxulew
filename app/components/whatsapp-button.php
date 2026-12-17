<?php
/**
 * Componente reutilizable: Botón flotante de WhatsApp
 * Posicionado de forma fija en la esquina inferior derecha en todas las páginas.
 */

if (!function_exists('ux_whatsapp_button')) {
    function ux_whatsapp_button(array $options = []): void {
        $baseUrl = $options['url'] ?? (defined('UX_BRAND') && !empty(UX_BRAND['whatsapp']) ? UX_BRAND['whatsapp'] : 'https://wa.me/525584628220');
        $message = $options['message'] ?? '';
        if ($message !== '') {
            $sep = str_contains($baseUrl, '?') ? '&' : '?';
            $href = $baseUrl . $sep . 'text=' . rawurlencode($message);
        } else {
            $href = $baseUrl;
        }

        $label = $options['label'] ?? 'WhatsApp';
        $ariaLabel = $options['aria_label'] ?? 'Contactar por WhatsApp';
        $showLabel = $options['show_label'] ?? false;
        $extraClass = trim((string) ($options['extra_class'] ?? ''));
        $btnClass = 'whatsapp-float-btn' . ($extraClass !== '' ? ' ' . $extraClass : '');
        ?>
        <div class="whatsapp-float-layer" aria-label="Acceso directo a WhatsApp">
          <a
            href="<?= htmlspecialchars($href) ?>"
            class="<?= htmlspecialchars($btnClass) ?>"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="<?= htmlspecialchars($ariaLabel) ?>"
            title="<?= htmlspecialchars($ariaLabel) ?>"
          >
            <svg class="whatsapp-float-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.92 11.92 0 0 0 5.83 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.19-1.24-6.19-3.51-8.42zM12.07 21.85h-.01a9.89 9.89 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.6-.24-.37a9.86 9.86 0 0 1-1.52-5.3c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 7c0 5.45-4.44 9.88-9.91 9.88zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.08 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/>
            </svg>
            <?php if ($showLabel): ?>
              <span class="whatsapp-float-label"><?= htmlspecialchars($label) ?></span>
            <?php endif; ?>
          </a>
        </div>
        <?php
    }
}
