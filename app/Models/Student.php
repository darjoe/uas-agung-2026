<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'nama',
        'pob',
        'dob',
        'alamat',
        'nama_ayah',
        'nama_ibu',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class);
    }
}
