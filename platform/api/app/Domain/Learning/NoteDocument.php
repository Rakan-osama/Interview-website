<?php

namespace App\Domain\Learning;

use Illuminate\Validation\ValidationException;

final class NoteDocument
{
    private const BLOCKS = ['paragraph', 'heading', 'blockquote', 'bulletList', 'orderedList', 'taskList', 'codeBlock', 'horizontalRule', 'table'];

    private const INLINE = ['text', 'hardBreak'];

    private const SIZES = ['12px', '14px', '16px', '18px', '20px', '24px', '32px'];

    private string $preview = '';

    public static function validate(array $document): string
    {
        $validator = new self;
        if (strlen(json_encode($document, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)) > 262144
            || ! $validator->node($document, ['doc'], 0)) {
            throw ValidationException::withMessages(['document' => 'Use supported note formatting and keep the note under 256 KB.']);
        }

        return trim($validator->preview);
    }

    private function node(mixed $node, array $allowed, int $depth): bool
    {
        if ($depth > 32 || ! is_array($node) || ! in_array($node['type'] ?? null, $allowed, true)
            || array_diff(array_keys($node), ['type', 'attrs', 'content', 'text', 'marks'])) {
            return false;
        }

        $type = $node['type'];
        $attrs = $node['attrs'] ?? [];
        $content = $node['content'] ?? [];
        if (! is_array($attrs) || ! is_array($content) || ! array_is_list($content) || ! $this->attributes($type, $attrs)) {
            return false;
        }

        if ($type === 'text') {
            $value = $node['text'] ?? null;
            if (! is_string($value) || $value === '' || $content !== []) {
                return false;
            }
            $this->addPreview($value);
        } elseif (array_key_exists('text', $node)) {
            return false;
        } else {
            $this->addPreview(' ');
        }

        if (array_key_exists('marks', $node) && (! in_array($type, self::INLINE, true) || ! $this->marks($node['marks']))) {
            return false;
        }

        $children = match ($type) {
            'doc', 'blockquote', 'tableCell', 'tableHeader', 'listItem', 'taskItem' => self::BLOCKS,
            'paragraph', 'heading' => self::INLINE,
            'bulletList', 'orderedList' => ['listItem'],
            'taskList' => ['taskItem'],
            'codeBlock' => ['text'],
            'table' => ['tableRow'],
            'tableRow' => ['tableCell', 'tableHeader'],
            default => [],
        };

        if (($children !== [] && ! in_array($type, ['paragraph', 'heading', 'codeBlock'], true) && $content === [])
            || (in_array($type, ['listItem', 'taskItem'], true) && ($content[0]['type'] ?? null) !== 'paragraph')) {
            return false;
        }

        foreach ($content as $child) {
            if (! $this->node($child, $children, $depth + 1) || ($type === 'codeBlock' && ! empty($child['marks']))) {
                return false;
            }
        }

        return true;
    }

    private function attributes(string $type, array $attrs): bool
    {
        $allowed = match ($type) {
            'paragraph' => ['textAlign'],
            'heading' => ['textAlign', 'level'],
            'orderedList' => ['start', 'type'],
            'taskItem' => ['checked'],
            'codeBlock' => ['language'],
            'tableCell', 'tableHeader' => ['colspan', 'rowspan', 'colwidth', 'align'],
            default => [],
        };
        if (array_diff(array_keys($attrs), $allowed)) {
            return false;
        }

        foreach ($attrs as $key => $value) {
            $valid = match ($key) {
                'textAlign' => in_array($value, [null, 'left', 'center', 'right', 'justify'], true),
                'align' => in_array($value, [null, 'left', 'center', 'right'], true),
                'level' => in_array($value, [1, 2, 3], true),
                'start' => is_int($value) && $value >= -100000 && $value <= 100000,
                'type' => in_array($value, [null, '1', 'a', 'A', 'i', 'I'], true),
                'checked' => is_bool($value),
                'language' => $value === null || (is_string($value) && preg_match('/\A[a-z0-9_+#.-]{1,40}\z/i', $value) === 1),
                'colspan', 'rowspan' => is_int($value) && $value >= 1 && $value <= 100,
                'colwidth' => $value === null || (is_array($value) && array_is_list($value) && count($value) === ($attrs['colspan'] ?? 1)
                    && ! array_filter($value, fn ($width) => ! is_int($width) || $width < 0 || $width > 5000)),
                default => false,
            };
            if (! $valid) {
                return false;
            }
        }

        return true;
    }

    private function marks(mixed $marks): bool
    {
        if (! is_array($marks) || ! array_is_list($marks)) {
            return false;
        }

        foreach ($marks as $mark) {
            if (! is_array($mark) || array_diff(array_keys($mark), ['type', 'attrs']) || ! is_array($mark['attrs'] ?? [])) {
                return false;
            }
            $attrs = $mark['attrs'] ?? [];
            $valid = match ($mark['type'] ?? null) {
                'bold', 'italic', 'underline', 'strike', 'code' => $attrs === [],
                'textStyle' => ! array_diff(array_keys($attrs), ['fontSize']) && in_array($attrs['fontSize'] ?? null, [null, ...self::SIZES], true),
                'link' => $this->link($attrs),
                default => false,
            };
            if (! $valid) {
                return false;
            }
        }

        return true;
    }

    private function link(array $attrs): bool
    {
        $href = $attrs['href'] ?? null;
        return ! array_diff(array_keys($attrs), ['href', 'target', 'rel', 'class', 'title'])
            && is_string($href) && strlen($href) <= 2048
            && preg_match('/\A(?:https?:\/\/[^\s]+|mailto:[^\s]+)\z/iu', $href) === 1
            && preg_match('/[\p{C}]/u', $href) === 0
            && in_array($attrs['target'] ?? null, [null, '_blank'], true)
            && in_array($attrs['rel'] ?? null, [null, 'noopener noreferrer nofollow'], true)
            && ($attrs['class'] ?? null) === null
            && (($attrs['title'] ?? null) === null || is_string($attrs['title']));
    }

    private function addPreview(string $value): void
    {
        $remaining = 160 - mb_strlen($this->preview);
        if ($remaining > 0) {
            $text = preg_replace('/\s+/u', ' ', $value);
            $this->preview .= mb_substr($this->preview === '' || str_ends_with($this->preview, ' ') ? ltrim($text) : $text, 0, $remaining);
        }
    }
}
