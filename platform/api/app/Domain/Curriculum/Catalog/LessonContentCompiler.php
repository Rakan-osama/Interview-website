<?php

namespace App\Domain\Curriculum\Catalog;

final class LessonContentCompiler
{
    public const CONTENT_REVISION = 4;

    public function compile(LessonDefinition $definition): array
    {
        $content = [
            ...$definition->content,
            'schemaVersion' => 2,
            'contentRevision' => self::CONTENT_REVISION,
            'depth' => 'full',
        ];
        $fields = [
            ...$definition->fields,
            'slug' => $definition->slug,
            'title' => $definition->title,
            'position' => $definition->position,
            'content_depth' => 'full',
            'learning_content' => $content,
        ];
        $hash = hash('sha256', json_encode([
            'trackLegacyKey' => $definition->trackLegacyKey,
            'fields' => $fields,
            'criteria' => $definition->criteria,
            'sourceKeys' => $definition->sourceKeys,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        $fields['learning_content']['contentHash'] = $hash;

        return [
            'fields' => $fields,
            'hash' => $hash,
            'criteria' => $definition->criteria,
            'sourceKeys' => $definition->sourceKeys,
        ];
    }
}
