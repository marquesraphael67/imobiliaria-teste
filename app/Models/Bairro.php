<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bairro extends Model
{
    protected $table = 'bairros';  // 👈 ADICIONE ESTA LINHA
    
    protected $fillable = ['nome', 'ordem'];

    public function imoveis(): HasMany
    {
        return $this->hasMany(Imovel::class);
    }
}