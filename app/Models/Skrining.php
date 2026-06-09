<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skrining extends Model
{
    protected $table = 'skrining';

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function jawabanSkrinings()
    {
        return $this->hasMany(JawabanSkrining::class);
    }
}
