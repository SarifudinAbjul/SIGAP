<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PertanyaanSkrining extends Model
{
    protected $table = 'pertanyaan_skrining';

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public function jawabanSkrinings()
    {
        return $this->hasMany(JawabanSkrining::class);
    }
}
