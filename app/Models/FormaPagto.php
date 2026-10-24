<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagto extends Model
{
    protected $table = 'forma_pagtos';
    protected $fillable = [
        'descricao',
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
            'active' => 'boolean',
        ];
    }

    /************************ Relationships ************************/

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
            ->with(['lancamentos'])
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');
            })
            ->when(filled($filter['active'] ?? null) || ($filter['active'] ?? null) === '0', function($query) use ($filter){
                $query->where('active', $filter['active']);
            })
            ->orderBy('descricao');
    }
}
