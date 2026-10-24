<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Extrato extends Model
{
    protected $table = 'extratos';
    protected $fillable = [
        'lancamento_id',
        'conta_id',
        'user_id',
        'data',
        'valor',
        'saldo',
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

    protected function casts(): array
    {
        return [
            'data'  => 'date',
            'valor' => MoneyCast::class,
            'saldo' => MoneyCast::class,
        ];
    }

    /************************ Relationships ************************/

    public function conta()
    {
        return $this->belongsTo(Conta::class);
    }

    public function lancamento()
    {
        return $this->belongsTo(Lancamento::class);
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
            ->with(['lancamento', 'conta', 'user'])
            ->when(!empty($filter['lancamento_id']), function($query) use ($filter){
                $query->where('lancamento_id', $filter['lancamento_id']);
            })
            ->when(!empty($filter['conta_id']), function($query) use ($filter){
                $query->where('conta_id', $filter['conta_id']);
            })
            ->when(!empty($filter['user_id']), function($query) use ($filter){
                $query->where('user_id', $filter['user_id']);
            })
            ->when(!empty($filter['data_inicial']), function($query) use ($filter){
                $query->where('data', '>=', $filter['data_inicial']);
            })
            ->when(!empty($filter['data_final']), function($query) use ($filter){
                $query->where('data', '<=', $filter['data_final']);
            })
            ->orderByDesc('data');
    }
}
