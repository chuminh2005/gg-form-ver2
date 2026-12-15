<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauHoiBieuMau extends Model
{
    protected $table = 'form_quizzes';

    protected $primaryKey = 'id_form_quiz';

    public $timestamps = false;

    protected $fillable = [
        'id_form_version',
        'id_section',
        'id_quiz_version',
        'order_index',
        'is_required',
        'points_override',
    ];
}
