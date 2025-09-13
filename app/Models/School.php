<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'school', 
        'address', 
        'students', 
        'sejarah', 
        'language', 
        'logo', 
        'color', 
        'font', 
        'user_register', 
        'default_role'
    ];

    protected $table = 'school_tables';
}
