<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LuotNopBai extends Model
{
    protected $table = 'form_submissions';

    protected $primaryKey = 'id_submission';

    public $timestamps = false;

    protected $fillable = [
        'id_form_version',
        'id_user',
        'attempt_number',
        'status',
        'started_at',
        'submitted_at',
        'total_score',
        'max_possible_score',
    ];
}
