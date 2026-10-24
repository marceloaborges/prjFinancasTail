<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class PlanoConta extends Model
{
    protected $table = 'plano_contas';
    protected $fillable = [
        'plano_conta_tipo_id',
        'plano_conta_classificacao_id',
        'operacao_id',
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

    public function lancamentos()
    {
        return $this->hasMany(Lancamento::class);
    }

    public function operacao()
    {
        return $this->belongsTo(Operacao::class);
    }

    public function planoContaClassificacao()
    {
        return $this->belongsTo(PlanoContaClassificacao::class);
    }

    public function planoContaTipo()
    {
        return $this->belongsTo(PlanoContaTipo::class);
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
            ->with(['planoContaTipo', 'planoContaClassificacao', 'operacao'])
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');
            })
            ->when(!empty($filter['plano_conta_tipo_id']), function($query) use ($filter){
                $query->where('plano_conta_tipo_id', $filter['plano_conta_tipo_id']);
            })
            ->when(!empty($filter['plano_conta_classificacao_id']), function($query) use ($filter){
                $query->where('plano_conta_classificacao_id', $filter['plano_conta_classificacao_id']);
            })
            ->when(!empty($filter['operacao_id']), function($query) use ($filter){
                $query->where('operacao_id', $filter['operacao_id']);
            })
            ->when(filled($filter['active'] ?? null) || ($filter['active'] ?? null) === '0', function($query) use ($filter){
                $query->where('active', $filter['active']);
            })
            ->orderBy('descricao');
    }
}
