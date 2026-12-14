<?php

namespace App\Support;

final class CodeLanguage
{
    public static function mode(?string $language, string $code): ?string
    {
        return match (strtolower(trim($language ?? ''))) {
            'php' => str_contains($code, '<?') ? 'application/x-httpd-php' : 'text/x-php',
            'sql' => 'text/x-sql',
            'html' => 'text/html',
            'css' => 'text/css',
            'js', 'javascript' => 'text/javascript',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'yaml', 'yml' => 'text/x-yaml',
            'bash', 'shell', 'sh' => 'shell',
            'powershell', 'ps1' => 'powershell',
            'dockerfile' => 'dockerfile',
            default => preg_match('/^\s*<\?php\b/i', $code) ? 'application/x-httpd-php' : null,
        };
    }
}
