<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseGrade extends Model
{
    protected $fillable = [
        'semester_id',
        'nama_mk',
        'sks',
        'nilai',
    ];

    protected function casts(): array
    {
        return ['sks' => 'integer'];
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }
}
