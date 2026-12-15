<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanChupCauHoi extends Model
{
    protected $table = 'submission_quiz_snapshots';

    protected $primaryKey = 'id_snapshot';

    public $timestamps = false;

    protected $fillable = [
        'id_submission',
        'id_quiz_version',
        'display_order',
        'allocated_points',
    ];
}
