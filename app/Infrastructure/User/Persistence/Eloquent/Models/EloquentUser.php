<?php

namespace App\Infrastructure\User\Persistence\Eloquent\Models;

use MongoDB\Laravel\Eloquent\Model;

class EloquentUser extends Model
{
    /**
     * La conexión de base de datos asociada con el modelo.
     *
     * @var string
     */
    protected $connection = 'mongodb';

    /**
     * La colección asociada con el modelo.
     *
     * @var string
     */
    protected $collection = 'users';

    /**
     * La clave primaria del modelo.
     *
     * @var string
     */
    protected $primaryKey = '_id';

    /**
     * El tipo de la clave primaria.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    protected $fillable = ['name', 'email', 'password'];
}
