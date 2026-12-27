<?php

namespace App\Models;

use App\Support\ImportedNoteDocument;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Note extends Model
{
    use SoftDeletes;

    public const CONTEXT = [
        'tags', 'book:id,title', 'lesson:id,title,slug,retired_at,lesson_group_id',
        'lesson.group:id,track_id', 'lesson.group.track:id,slug,title', 'track:id,title,slug',
    ];

    protected $fillable = ['title', 'body', 'body_is_markdown', 'pinned', 'lesson_id', 'track_id', 'book_id'];

    protected $casts = [
        'body_is_markdown' => 'boolean',
        'document' => 'array', 'content'=>'array', 'favorite'=>'boolean', 'is_draft'=>'boolean', 'archived'=>'boolean', 'revision'=>'integer',
        'pinned' => 'boolean',
    ];

    #[Scope]
    protected function ownedBy(Builder $query, User $owner): void
    {
        $query->where('user_id', $owner->id);
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_draft',false)->where('archived',false);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function additionalLessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class,'note_lesson');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    public function hasImportedDocument(): bool
    {
        return !$this->body_is_markdown && ($this->document['type'] ?? null) === 'doc';
    }

    public function editableBody(): string
    {
        return $this->hasImportedDocument() ? ImportedNoteDocument::markdown($this->document) : $this->body;
    }

    public function preview(): string
    {
        if ($this->schema_version) return $this->summary ?? '';
        $text = Str::substr($this->editableBody(), 0, 600);
        if ($this->body_is_markdown || $this->hasImportedDocument()) {
            $html = Str::markdown($text, ['html_input' => 'strip', 'max_nesting_level' => 20]);
            $text = html_entity_decode(strip_tags(preg_replace('~<pre>.*?</pre>~s', ' ', $html)), ENT_QUOTES | ENT_HTML5);
        }

        return Str::limit(Str::squish($text), 120, '…');
    }
}
