<?php

namespace App\Support;

final class CodeLanguage
{
    // Reviewed legacy records whose imported metadata only specifies "text".
    public static function legacyArtifact(string $track, string $lesson, ?string $key, string $kind): string
    {
        if (in_array($key, ['01M99N11MKD81WCV40FMCZW1D5', '01M99N11NB3SDG49ED695B9Y1E'], true)) {
            return 'php';
        }
        if ($kind !== 'code') {
            return 'text';
        }
        if ($track === 'problem-solving-with-php-25') {
            return 'php';
        }

        return match ($lesson) {
            'git-objects-history', 'quality-gates', 'trusted-container-release' => 'bash',
            'container-image-model', 'multistage-build-cache', 'container-runtime-safety' => 'dockerfile',
            'protected-pull-requests', 'compose-service-topology', 'actions-execution-model',
            'cache-artifact-promotion', 'workflow-security' => 'yaml',
            default => 'text',
        };
    }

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
