<?php

namespace App\Domain\Curriculum\Catalog;

use JsonSerializable;

final readonly class LessonDefinition implements JsonSerializable
{
    public function __construct(
        public string $trackLegacyKey,
        public array $track,
        public string $legacyKey,
        public string $slug,
        public string $title,
        public int $position,
        public array $fields,
        public array $content,
        public array $criteria,
        public array $sourceKeys,
    ) {}

    public static function fromArray(array $track, array $lesson): self
    {
        return new self(
            trackLegacyKey: (string) $track['legacyKey'],
            track: $track,
            legacyKey: (string) $lesson['legacyKey'],
            slug: (string) $lesson['slug'],
            title: (string) $lesson['title'],
            position: (int) $lesson['position'],
            fields: (array) $lesson['fields'],
            content: (array) $lesson['content'],
            criteria: (array) $lesson['criteria'],
            sourceKeys: array_values((array) $lesson['sourceKeys']),
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'trackLegacyKey' => $this->trackLegacyKey,
            'legacyKey' => $this->legacyKey,
            'slug' => $this->slug,
            'title' => $this->title,
            'position' => $this->position,
            'fields' => $this->fields,
            'content' => $this->content,
            'criteria' => $this->criteria,
            'sourceKeys' => $this->sourceKeys,
        ];
    }
}
