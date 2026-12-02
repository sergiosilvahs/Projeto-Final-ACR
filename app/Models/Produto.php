<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'nome',
        'marca',
        'preco',
        'descricao',
        'imagem_url',
        'stock',
        'aprovado',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'stock' => 'integer',
            'aprovado' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function scopeAprovados($query)
    {
        return $query->where('aprovado', true);
    }
}
