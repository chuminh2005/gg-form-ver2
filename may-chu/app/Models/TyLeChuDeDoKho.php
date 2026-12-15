<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TyLeChuDeDoKho extends Model
{
    protected $table = 'topic_difficult_proportion';

    protected $primaryKey = 'id_proportion';

    public $timestamps = false;

    protected $fillable = [
        'id_form_version',
        'id_topic',
        'id_difficult',
        'proportion_pct',
        'question_count',
    ];
}
