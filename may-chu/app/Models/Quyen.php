<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quyen extends Model
{
    protected $table = 'permissions';

    protected $primaryKey = 'id_permission';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];
}
