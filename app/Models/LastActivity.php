<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LastActivity extends Model
{
    //
    protected $fillable = [
        'title',
        'keterangan',
        'admins',
        'icon',
        'category',
    ];
}
