<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanBieuMau extends Model
{
    protected $table = 'form_sections';

    protected $primaryKey = 'id_section';

    public $timestamps = false;

    protected $fillable = [
        'id_form_version',
        'title',
        'description',
        'order_index',
    ];
}
