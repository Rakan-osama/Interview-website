<?php

namespace App\Support;

final class CodeLanguage
{
    public static function name(?string $language, string $code): string
    {
        return match (self::mode($language, $code)) {
            'application/x-httpd-php', 'text/x-php' => 'php',
            'text/x-sql' => 'sql',
            'text/html' => 'html',
            'application/json' => 'json',
            'application/xml' => 'xml',
            'text/javascript' => 'javascript',
            'text/css' => 'css',
            'text/x-yaml' => 'yaml',
            'shell' => 'bash',
            'powershell' => 'powershell',
            'dockerfile' => 'dockerfile',
            'blade' => 'blade',
            default => 'plaintext',
        };
    }

    public static function mode(?string $language, string $code): ?string
    {
        return match (strtolower(trim($language ?? ''))) {
            'php' => str_contains($code, '<?') ? 'application/x-httpd-php' : 'text/x-php',
            'sql', 'mysql', 'mariadb', 'sqlite' => 'text/x-sql',
            'blade', 'blade.php' => 'blade',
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
