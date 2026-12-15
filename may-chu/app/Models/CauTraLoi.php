<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauTraLoi extends Model
{
    protected $table = 'response_answers';

    protected $primaryKey = 'id_answer';

    public $timestamps = false;

    protected $fillable = [
        'id_submission',
        'id_quiz_version',
        'answer_text',
        'scale_value',
        'is_correct',
        'auto_score',
        'manual_score',
        'graded_by',
        'graded_at',
        'grader_feedback',
    ];
}
