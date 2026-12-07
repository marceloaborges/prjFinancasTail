<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Banco extends Model
{
    protected $table = 'bancos';
    protected $fillable = [
        'codigo',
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
            'active'   => 'boolean',
        ];
    }

    /************************ Relationships ************************/

    public function userAdd()
    {
        return $this->belongsTo(User::class, 'user_add');
    }

    public function userUpd()
    {
        return $this->belongsTo(User::class, 'user_upd');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function contas()
    {
        return $this->hasMany(Conta::class);
    }

    /************************ Methods ************************/

    public function scopeSearch($query, $filter = NULL)
    {
        $data = $query
            ->with(['contas'])
            ->when(isset($filter['codigo']), function($query) use ($filter){
                $query->where('codigo', 'LIKE', '%' . $filter['codigo'] . '%');                        
            })
            ->when(isset($filter['descricao']), function($query) use ($filter){
                $query->where('descricao', 'LIKE', '%' . $filter['descricao'] . '%');                        
            })
            ->when(filled($filter['active'] ?? null) || ($filter['active'] ?? null) === '0', function($query) use ($filter) {
                $query->where('active', $filter['active']);
            })
            ->orderBy('descricao');
        return $data;
    } 
}
