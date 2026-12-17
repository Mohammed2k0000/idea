<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Step extends Model
{
    public function idea():BelongsTo
    {
        return $this->belongsTo(Idea::class);
    }
    /** @use HasFactory<\Database\Factories\StepFactory> */
    use HasFactory;
}
