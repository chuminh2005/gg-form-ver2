<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrongSoDoKho extends Model
{
    protected $table = 'difficult_point_mapping';

    protected $primaryKey = 'id_mapping';

    public $timestamps = false;

    protected $fillable = [
        'id_scoring_config',
        'id_difficult',
        'weight',
        'calc_mode',
        'description',
    ];
}
