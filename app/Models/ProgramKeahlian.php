<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramKeahlian extends Model
{
    protected $fillable = [
        'nama_program',
        'keterangan_program',
        'logo_program',
        'created_at',
        'updated_at',
    ];
}
