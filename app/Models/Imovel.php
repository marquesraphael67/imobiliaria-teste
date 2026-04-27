<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Imovel extends Model
{
    protected $table = 'imoveis';
    
    protected $fillable = [
        'titulo', 'valor', 'bairro_id', 'tipo', 'status', 
        'descricao', 'quartos', 'banheiros', 'area', 
        'caracteristicas', 'imagens', 'ativo'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'ativo' => 'integer'
    ];

    public function bairro(): BelongsTo
    {
        return $this->belongsTo(Bairro::class);
    }

    // Retorna array com todas as imagens
    public function getImagensArrayAttribute(): array
    {
        if (!$this->imagens) {
            return ['https://via.placeholder.com/800x400?text=Sem+Imagem'];
        }
        
        $imagens = explode(',', $this->imagens);
        
        return array_map(function($img) {
            $img = trim($img);
            // Se for upload local (não começa com http)
            if (!preg_match('/^http(s)?:\/\//', $img)) {
                return asset('storage/' . $img);
            }
            // Se for URL externa
            return $img;
        }, $imagens);
    }
    
    // Retorna a primeira imagem (para o card)
    public function getPrimeiraImagemAttribute()
    {
        $imagens = $this->imagens_array;
        return $imagens[0];
    }
    
    // Campo virtual para acessar no JSON
    protected $appends = ['primeira_imagem', 'imagens_array'];
}