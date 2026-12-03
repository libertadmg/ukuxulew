<?php
/**
 * Ukux Ulew — Helpers de Rutas Portátiles (100% Migrables)
 *
 * Detecta automáticamente si el sitio opera en la raíz de un dominio (/) o dentro
 * de cualquier subdirectorio (/ukuxulew, /clientes/ukuxulew, etc.), tanto si el
 * DocumentRoot apunta a la raíz del proyecto como si apunta a public/.
 */

function ux_base_path(): string {
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $envBase = getenv('UKUX_BASE_PATH');
    if (is_string($envBase) && $envBase !== '') {
        $norm = '/' . trim($envBase, '/');
        $base = $norm === '/' ? '' : $norm;
        return $base;
    }

    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptFile = realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $publicDir  = realpath(dirname(__DIR__) . '/public');
    $reqPath    = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

    $detected = '';
    if ($scriptName !== '' && $scriptFile !== false && $publicDir !== false) {
        $scriptFileNorm = str_replace('\\', '/', $scriptFile);
        $publicDirNorm  = rtrim(str_replace('\\', '/', $publicDir), '/');

        if (str_starts_with($scriptFileNorm, $publicDirNorm . '/')) {
            $relInsidePublic = substr($scriptFileNorm, strlen($publicDirNorm)); // ej. /index.php o /tienda/index.php
            if (str_ends_with($scriptName, $relInsidePublic)) {
                $detected = substr($scriptName, 0, -strlen($relInsidePublic));
            }
        }
    }

    if ($detected === '' && $scriptName !== '' && str_starts_with($scriptName, '/')) {
        $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        if ($dir !== '' && $dir !== '.') {
            $detected = $dir;
        }
    }

    // Si Apache / LiteSpeed reescribió internamente desde .htaccess raíz hacia public/index.php,
    // retiramos el segmento "/public" cuando no forma parte visible del REQUEST_URI.
    if ($detected !== '' && (str_ends_with($detected, '/public') || $detected === '/public')) {
        $withoutPublic = substr($detected, 0, -strlen('/public'));
        $publicPrefix  = $withoutPublic . '/public/';
        if (!str_starts_with($reqPath . '/', $publicPrefix)) {
            $detected = $withoutPublic;
        }
    }

    $detected = rtrim($detected, '/');
    $base = $detected === '/' ? '' : $detected;
    return $base;
}

function ux_url(string $path = '/'): string {
    if (
        $path === ''
        || str_starts_with($path, '#')
        || preg_match('#^(?:https?:)?//#i', $path)
        || preg_match('#^(?:mailto|tel|javascript|data):#i', $path)
    ) {
        return $path;
    }

    $base = ux_base_path();
    $normalized = '/' . ltrim($path, '/');

    if ($normalized === '/') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base . $normalized;
}

function ux_asset_url(string $relativePath): string {
    if (
        $relativePath === ''
        || preg_match('#^(?:https?:)?//#i', $relativePath)
        || preg_match('#^data:#i', $relativePath)
    ) {
        return $relativePath;
    }

    $clean = '/' . ltrim($relativePath, '/');
    $full  = dirname(__DIR__) . '/public' . $clean;
    $v     = is_file($full) ? (string) filemtime($full) : '1';
    return ux_url($clean) . '?v=' . $v;
}

function ux_site_url(string $path = '/'): string {
    $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host === '') {
        return ux_url($path);
    }

    $forwardedProto = strtolower(trim((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')));
    $isHttps = ($forwardedProto === 'https')
        || (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
        || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');

    $scheme = $isHttps ? 'https' : 'http';
    return $scheme . '://' . $host . ux_url($path);
}

function ux_strip_base_path(string $rawPath): string {
    $base = ux_base_path();
    if ($base !== '' && ($rawPath === $base || str_starts_with($rawPath, $base . '/'))) {
        $stripped = substr($rawPath, strlen($base));
        return $stripped === '' ? '/' : $stripped;
    }
    return $rawPath;
}

function ux_request_path(): string {
    $rawPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    $rawPath = ux_strip_base_path($rawPath);

    $path = '/' . trim($rawPath, '/');
    if ($path === '/index.php') {
        return '/';
    }
    if (str_ends_with($path, '/index.php')) {
        return substr($path, 0, -10) ?: '/';
    }
    return $path;
}
