<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GocCauHoi extends Model
{
    protected $table = 'quiz_bank_entries';

    protected $primaryKey = 'id_quiz_bank';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'id_topic',
        'current_version_id',
        'created_by',
        'created_at',
    ];
}
