<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Necesidad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'necesidades';
    protected $primaryKey = 'idNecesidad';
    public $timestamps = false;

    protected $fillable = [
        'idEmprendimiento',
        'idEvento',
        'descripcion',
    ];

    public function emprendimiento()
    {
        return $this->belongsTo(Emprendimiento::class, 'idEmprendimiento', 'idEmprendimiento');
    }
}