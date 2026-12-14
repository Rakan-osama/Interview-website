<?php

namespace App\Support;

final class ImportedNoteDocument
{
    public static function markdown(array $document): string
    {
        return self::block($document);
    }

    public static function text(array $node): string
    {
        return $node['text'] ?? implode('', array_map(self::text(...), $node['content'] ?? []));
    }

    private static function block(array $node): string
    {
        $children = $node['content'] ?? [];

        return match ($node['type'] ?? '') {
            'paragraph' => implode('', array_map(self::inline(...), $children)),
            'heading' => str_repeat('#', max(2, min(6, (int) ($node['attrs']['level'] ?? 2))))
                .' '.implode('', array_map(self::inline(...), $children)),
            'codeBlock' => self::codeBlock($node),
            'bulletList', 'orderedList' => implode("\n", array_map(
                fn (array $item) => ($node['type'] === 'bulletList' ? '- ' : '1. ')
                    .str_replace("\n", "\n    ", self::block($item)),
                $children,
            )),
            'blockquote' => '> '.str_replace("\n", "\n> ", implode("\n\n", array_map(self::block(...), $children))),
            'text', 'hardBreak' => self::inline($node),
            default => implode("\n\n", array_map(self::block(...), $children)),
        };
    }

    private static function inline(array $node): string
    {
        if (($node['type'] ?? '') === 'hardBreak') {
            return "  \n";
        }

        $text = self::text($node);
        $marks = array_column($node['marks'] ?? [], 'type');
        if (in_array('code', $marks, true)) {
            $fence = self::fence($text, 1);
            return $fence.' '.$text.' '.$fence;
        }

        $text = preg_replace('/([[:punct:]])/', '\\\\$1', $text);
        if (in_array('bold', $marks, true)) {
            $text = '**'.$text.'**';
        }
        if (in_array('italic', $marks, true)) {
            $text = '*'.$text.'*';
        }

        return $text;
    }

    private static function codeBlock(array $node): string
    {
        $code = self::text($node);
        $fence = self::fence($code, 3);
        $language = $node['attrs']['language'] ?? '';
        $language = is_string($language) && preg_match('/^[a-z0-9_-]+$/i', $language) ? $language : '';

        return $fence.$language."\n".$code."\n".$fence;
    }

    private static function fence(string $text, int $minimum): string
    {
        preg_match_all('/\x60+/', $text, $matches);
        $width = max([$minimum - 1, ...array_map(strlen(...), $matches[0])]) + 1;

        return str_repeat("\x60", $width);
    }
}
