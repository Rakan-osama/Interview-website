<?php

namespace App\Models;

use App\Models\Concerns\UsesUlids;
use Illuminate\Database\Eloquent\Model;

final class QuestionResponse extends Model
{
    use UsesUlids;
    protected $guarded = [];
    protected function casts(): array { return ['response' => 'array', 'feedback' => 'array', 'submitted_at' => 'datetime']; }
}
