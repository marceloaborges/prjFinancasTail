<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Conta extends Model
{
    protected $table = 'contas';
    protected $fillable = [
        'conta_tipo_id',
        'banco_id',
        'user_id',
        'agencia',
        'conta',
        'descricao',
        'saldo_inicial',
        'active',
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

    protected function casts(): array
    {
        return [
            'saldo_inicial' => MoneyCast::class,
            'active'        => 'boolean',
        ];
    }

    /************************ Relationships ************************/

    public function banco()
    {
        return $this->belongsTo(Banco::class);
    }

    public function cartoes()
    {
        return $this->hasMany(Cartao::class);
    }

    public function contaTipo()
    {
        return $this->belongsTo(ContaTipo::class);
    }

    public function extratos()
    {
        return $this->hasMany(Extrato::class);
    }

    public function lancamentos()
    {
        return $this->hasMany(Lancamento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
            ->with(['contaTipo', 'banco', 'user'])
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');
            })
            ->when(!empty($filter['agencia']), function($query) use ($filter){
                $query->where('agencia', 'LIKE', '%' . $filter['agencia'] . '%');
            })
            ->when(!empty($filter['conta']), function($query) use ($filter){
                $query->where('conta', 'LIKE', '%' . $filter['conta'] . '%');
            })
            ->when(!empty($filter['conta_tipo_id']), function($query) use ($filter){
                $query->where('conta_tipo_id', $filter['conta_tipo_id']);
            })
            ->when(!empty($filter['banco_id']), function($query) use ($filter){
                $query->where('banco_id', $filter['banco_id']);
            })
            ->when(filled($filter['active'] ?? null) || ($filter['active'] ?? null) === '0', function($query) use ($filter){
                $query->where('active', $filter['active']);
            })
            ->orderBy('descricao');
    }
}
