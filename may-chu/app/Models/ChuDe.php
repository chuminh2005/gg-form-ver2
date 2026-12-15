<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChuDe extends Model
{
    protected $table = 'topics';

    protected $primaryKey = 'id_topic';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];
}
