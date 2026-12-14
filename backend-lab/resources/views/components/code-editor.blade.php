@props(['language' => 'php', 'label', 'code' => ''])
@include('editor-assets')
<textarea {{ $attributes->class('form-control') }} aria-label="{{ $label }}"
          data-code="{{ match ($language) { 'php' => 'application/x-httpd-php', 'sql' => 'text/x-sql', default => 'text/plain' } }}">{{ "\n".$code }}</textarea>
