<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhienBanCauHoi extends Model
{
    protected $table = 'quiz_versions';

    protected $primaryKey = 'id_quiz_version';

    public $timestamps = false;

    protected $fillable = [
        'id_quiz_bank',
        'version_number',
        'id_quiz_type',
        'id_difficult',
        'id_topic',
        'title',
        'question_text',
        'media_url',
        'default_required',
        'allow_multiple',
        'updated_by',
        'created_at',
    ];
}
