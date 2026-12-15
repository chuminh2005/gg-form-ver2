<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiaSeBieuMau extends Model
{
    protected $table = 'form_shared';

    protected $primaryKey = 'id_share';

    public $timestamps = false;

    protected $fillable = [
        'id_form_bank',
        'id_user',
        'id_permission',
        'status_share',
        'shared_at',
        'shared_by',
    ];
}
