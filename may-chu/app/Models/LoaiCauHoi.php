<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiCauHoi extends Model
{
    protected $table = 'quiz_types';

    protected $primaryKey = 'id_quiz_type';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];
}
