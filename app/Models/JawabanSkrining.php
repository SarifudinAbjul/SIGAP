<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSkrining extends Model
{
    protected $table = 'jawaban_skrining';

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public function skrining()
    {
        return $this->belongsTo(Skrining::class);
    }

    public function pertanyaanSkrining()
    {
        return $this->belongsTo(PertanyaanSkrining::class);
    }
}
