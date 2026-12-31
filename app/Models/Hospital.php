<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Hospital extends Model
{
    use HasFactory;
    use Translatable;

    protected $fillable = [
        'phone',
        'email',
        'address',
        'status',
    ];

    public $translatedAttributes = [
        'name',
        'description',
    ];

    public bool $useTranslationFallback = true;

    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }
}
