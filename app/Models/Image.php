<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Image extends Model
{
    use HasFactory;
    protected $fillable = [
        'filename',
    ];

    public function imageable(): MorphTo
    {
        // Relationship one to one
        return $this->morphTo();
    }
    // public function imageable()
    // {
    //     // Relationship one to one
    //     return $this->morphTo();
    // }
}
