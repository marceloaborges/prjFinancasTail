<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Cartao extends Model
{
    protected $table = 'cartoes';
    protected $fillable = [
        'descricao',
        'dia_fechamento',
        'dia_vencimento',
        'bandeira_id',
        'conta_id',
        'numero_cartao',
        'nome',
        'validade',
        'limite',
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
            'validade' => 'date',
            'limite'   => MoneyCast::class,
            'active'   => 'boolean',
        ];
    }

    /************************ Relationships ************************/

    public function bandeira()
    {
        return $this->belongsTo(Bandeira::class);
    }

    public function conta()
    {
        return $this->belongsTo(Conta::class);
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
            ->with(['bandeira', 'conta'])
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');
            })
            ->when(!empty($filter['bandeira_id']), function($query) use ($filter){
                $query->where('bandeira_id', $filter['bandeira_id']);
            })
            ->when(!empty($filter['conta_id']), function($query) use ($filter){
                $query->where('conta_id', $filter['conta_id']);
            })
            ->when(filled($filter['active'] ?? null) || ($filter['active'] ?? null) === '0', function($query) use ($filter){
                $query->where('active', $filter['active']);
            })
            ->orderBy('descricao');
    }
}
