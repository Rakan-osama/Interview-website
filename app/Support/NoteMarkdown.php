<?php

namespace App\Support;

use League\CommonMark\CommonMarkConverter;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\IndentedCode;

final class NoteMarkdown
{
    public static function render(string $markdown): string
    {
        $converter = new CommonMarkConverter([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
            'max_delimiters_per_line' => 1000,
        ]);
        $converter->getEnvironment()
            ->addExtension(new \League\CommonMark\Extension\Strikethrough\StrikethroughExtension)
            ->addExtension(new \League\CommonMark\Extension\TaskList\TaskListExtension)
            ->addExtension(new \League\CommonMark\Extension\Table\TableExtension)
            ->addRenderer(FencedCode::class, new NoteCodeRenderer, 10)
            ->addRenderer(IndentedCode::class, new NoteCodeRenderer, 10);

        return (string) $converter->convert($markdown);
    }
}
