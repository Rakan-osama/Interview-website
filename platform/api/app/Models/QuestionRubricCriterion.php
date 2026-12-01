<?php

namespace App\Models;

use App\Models\Concerns\UsesUlids;
use Illuminate\Database\Eloquent\Model;

final class QuestionRubricCriterion extends Model
{
    use UsesUlids;
    protected $guarded = [];
    protected function casts(): array { return ['evidence_terms' => 'array']; }
}
