<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emprendedor extends Model
{
    use HasFactory, SoftDeletes;

protected $table = 'emprendedores';
protected $primaryKey = 'idEmprendedor';
public $timestamps = false;

    protected $fillable = [
        'nombreEmprendedor',
        'apellido',
        'domicilio',
        'contacto',
        'email',
        'dni',
        'formalizacion',
    ];

    public function emprendimientos()
    {
        return $this->belongsToMany(
            Emprendimiento::class,
            'emprendedor_emprendimiento',
            'idEmprendedor',
            'idEmprendimiento'
        );
    }
}
