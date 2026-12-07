<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participante extends Model
{
    protected $table = 'participantes';
    protected $fillable = [
        'nome',
        'documento',
        'telefone',
        'email',
        'cep',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade_id',
        'observacao',
    ];

    public static function boot()
    {
        parent::boot();

        self::creating(function($model){
            $model->user_add = Auth()->User()->id;
        });

        self::updating(function($model){
            $model->user_upd = Auth()->User()->id;
        });
    }

    /************************ Relationships ************************/

    public function cidade()
    {
        return $this->belongsTo(Cidade::class);
    }

    public function lancamentos()
    {
        return $this->hasMany(Lancamento::class);
    }

    public function userAdd()
    {
        return $this->belongsTo(User::class, 'user_add');
    }

    public function userUpd()
    {
        return $this->belongsTo(User::class, 'user_upd');
    }

    /************************ Methods ************************/

    public function scopeSearch($query, $filter = NULL)
    {
        return $query
            ->with(['cidade'])
            ->when(isset($filter['nome']), function($query) use ($filter){
                $query->where('nome', 'LIKE', '%' . $filter['nome'] . '%');
            })
            ->when(isset($filter['documento']), function($query) use ($filter){
                $query->where('documento', 'LIKE', '%' . $filter['documento'] . '%');
            })
            ->when(isset($filter['email']), function($query) use ($filter){
                $query->where('email', 'LIKE', '%' . $filter['email'] . '%');
            })
            ->when(!empty($filter['cidade_id']), function($query) use ($filter){
                $query->where('cidade_id', $filter['cidade_id']);
            })
            ->orderBy('nome');
    }
}
