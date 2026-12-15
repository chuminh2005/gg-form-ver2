<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GocBieuMau extends Model
{
    protected $table = 'form_bank_entries';

    protected $primaryKey = 'id_form_bank';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'id_topic',
        'current_version_id',
        'created_by',
        'created_at',
    ];
}
