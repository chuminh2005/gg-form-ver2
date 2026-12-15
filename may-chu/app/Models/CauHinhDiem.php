<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauHinhDiem extends Model
{
    protected $table = 'form_scoring_config';

    protected $primaryKey = 'id_scoring_config';

    public $timestamps = false;

    protected $fillable = [
        'id_form_version',
        'score_mode',
        'total_max_score',
        'pass_score',
        'description',
    ];
}
