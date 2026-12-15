<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaiTro extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'id_role';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];
}
