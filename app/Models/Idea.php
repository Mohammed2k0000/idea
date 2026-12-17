<?php

namespace App\Models;

use App\ideaStatus;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Idea extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'links',
        'image_path',
    ];

    protected $casts = [
        'links' => 'array',
        'status'=> ideaStatus::class,
    ];

    protected $attributes = [
        'status'=> ideaStatus::PENDING,
         'links'  => '[]'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


   public function steps(): HasMany
   {
        return $this->hasMany(Step::class);

   }

    /** @use HasFactory<\Database\Factories\IdeaFactory> */
    use HasFactory;
}
