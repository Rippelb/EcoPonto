<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PontoColeta extends Model
{
    protected $fillable = ['nome', 'bairro', 'tipo_residuo', 'ativo'];

    public function descartes()
    {
        return $this->hasMany(Descarte::class);
    }
}
