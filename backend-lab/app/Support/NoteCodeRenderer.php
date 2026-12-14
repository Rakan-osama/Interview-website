<?php

namespace App\Support;

use Illuminate\View\ComponentAttributeBag;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\IndentedCode;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class NoteCodeRenderer implements NodeRendererInterface
{
    /** @param FencedCode|IndentedCode $node */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        return view('components.code-editor', [
            'attributes' => new ComponentAttributeBag,
            'label' => 'Note code',
            'language' => $node instanceof FencedCode ? ($node->getInfoWords()[0] ?? 'text') : 'text',
            'code' => $node->getLiteral(),
        ])->render();
    }
}
