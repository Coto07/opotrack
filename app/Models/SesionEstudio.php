<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesionEstudio extends Model
{
    protected $table = 'sesiones_estudio';

    protected $fillable = ['tema_id', 'fecha', 'completada'];

    protected $casts = [
        'fecha' => 'date',
        'completada' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }
}
