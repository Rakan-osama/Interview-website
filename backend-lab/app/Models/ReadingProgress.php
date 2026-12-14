<?php

namespace App\Models;

use App\Enums\ReadingStatus;
use Illuminate\Database\Eloquent\Model;

class ReadingProgress extends Model
{
    protected $table = 'reading_progress';

    protected $fillable = ['user_id', 'book_id', 'status', 'page', 'chapter', 'started_on', 'completed_on', 'percent'];

    protected $casts = [
        'status' => ReadingStatus::class,
        'page' => 'integer',
        'chapter' => 'integer',
        'percent' => 'integer',
        'started_on' => 'date',
        'completed_on' => 'date',
    ];
}
