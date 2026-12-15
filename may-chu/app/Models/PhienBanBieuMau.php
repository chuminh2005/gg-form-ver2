<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhienBanBieuMau extends Model
{
    protected $table = 'form_versions';

    protected $primaryKey = 'id_form_version';

    public $timestamps = false;

    protected $fillable = [
        'id_form_bank',
        'version_number',
        'title',
        'description',
        'form_type',
        'is_scored',
        'is_published',
        'allow_anonymous',
        'time_limit_min',
        'max_attempts',
        'shuffle_questions',
        'shuffle_options',
        'show_result_mode',
        'open_at',
        'close_at',
        'updated_by',
        'created_at',
    ];
}
