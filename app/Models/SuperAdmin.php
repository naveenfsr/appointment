<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class SuperAdmin extends Authenticatable
{   
    protected $table = 'superadmins';
    protected $fillable = ['name','email','password', 'phone'];
    protected $hidden = ['password'];
}

