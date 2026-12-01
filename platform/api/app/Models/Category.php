<?php

namespace App\Models;

use App\Models\Concerns\UsesUlids;
use Illuminate\Database\Eloquent\Model;

final class Category extends Model
{
    use UsesUlids;
    protected $guarded = [];
}
