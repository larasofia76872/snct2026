<?php
declare(strict_types=1);

/** Configurações institucionais reutilizadas nas páginas. */
return [
    'name' => getenv('APP_NAME') ?: 'Mulheres que Inspiram',
    'url' => rtrim(getenv('APP_URL') ?: '', '/'),
    'timezone' => 'America/Sao_Paulo',
];
