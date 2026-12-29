<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'hospital_id',
        'locale',
        'name',
        'description',
    ];

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
}
