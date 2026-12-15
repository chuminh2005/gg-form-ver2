<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MucDoKho extends Model
{
    protected $table = 'difficulty_levels';

    protected $primaryKey = 'id_difficult';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'level_rank',
        'description',
    ];
}
