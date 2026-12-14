<?php

namespace App\Models;

use App\Support\ImportedNoteDocument;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'body', 'body_is_markdown', 'pinned', 'lesson_id', 'track_id', 'book_id'];

    protected $casts = [
        'body_is_markdown' => 'boolean',
        'document' => 'array',
        'pinned' => 'boolean',
    ];

    #[Scope]
    protected function ownedBy(Builder $query, User $owner): void
    {
        $query->where('user_id', $owner->id);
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
}
