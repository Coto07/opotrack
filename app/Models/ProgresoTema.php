<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresoTema extends Model
{
    protected $table = 'progreso_tema';

    protected $fillable = ['tema_id', 'estado'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }
}
