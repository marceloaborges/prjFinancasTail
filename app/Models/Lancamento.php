<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Lancamento extends Model
{
    protected $table = 'lancamentos';
    protected $fillable = [
        'forma_pagto_id',
        'cartao_id',
        'plano_conta_id',
        'conta_id',
        'participante_id',
        'data_operacao',
        'data_vencimento',
        'data_pagamento',
        'descricao',
        'valor',
        'desconto',
        'acrescimo',
        'valor_realizado',
        'observacao',
        'consolidada',
        'numero_parcela',
        'total_parcelas',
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
            'data_operacao'   => 'date',
            'data_vencimento' => 'date',
            'data_pagamento'  => 'date',
            'valor'           => MoneyCast::class,
            'desconto'        => MoneyCast::class,
            'acrescimo'       => MoneyCast::class,
            'valor_realizado' => MoneyCast::class,
            'consolidada'     => 'boolean',
        ];
    }

    /************************ Relationships ************************/

    public function cartao()
    {
        return $this->belongsTo(Cartao::class);
    }

    public function conta()
    {
        return $this->belongsTo(Conta::class);
    }

    public function extratos()
    {
        return $this->hasMany(Extrato::class);
    }

    public function formaPagto()
    {
        return $this->belongsTo(FormaPagto::class, 'forma_pagto_id');
    }

    public function participante()
    {
        return $this->belongsTo(Participante::class);
    }

    public function planoConta()
    {
        return $this->belongsTo(PlanoConta::class);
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
            ->with(['formaPagto', 'cartao', 'planoConta', 'conta'])
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');
            })
            ->when(!empty($filter['forma_pagto_id']), function($query) use ($filter){
                $query->where('forma_pagto_id', $filter['forma_pagto_id']);
            })
            ->when(!empty($filter['cartao_id']), function($query) use ($filter){
                $query->where('cartao_id', $filter['cartao_id']);
            })
            ->when(!empty($filter['plano_conta_id']), function($query) use ($filter){
                $query->where('plano_conta_id', $filter['plano_conta_id']);
            })
            ->when(!empty($filter['conta_id']), function($query) use ($filter){
                $query->where('conta_id', $filter['conta_id']);
            })
            ->when(!empty($filter['participante_id']), function($query) use ($filter){
                $query->where('participante_id', $filter['participante_id']);
            })
            ->when(filled($filter['consolidada'] ?? null) || ($filter['consolidada'] ?? null) === '0', function($query) use ($filter){
                $query->where('consolidada', $filter['consolidada']);
            })
            ->when(!empty($filter['data_inicial']), function($query) use ($filter){
                $query->where('data_operacao', '>=', $filter['data_inicial']);
            })
            ->when(!empty($filter['data_final']), function($query) use ($filter){
                $query->where('data_operacao', '<=', $filter['data_final']);
            })
            ->orderByDesc('data_operacao');
    }
}
