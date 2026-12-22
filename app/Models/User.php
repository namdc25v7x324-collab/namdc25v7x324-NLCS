<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public $timestamps = false;

    protected $fillable = ['username', 'password', 'fullname', 'email', 'phone', 'address'];

    protected $visible = ['id', 'username', 'fullname', 'email', 'phone', 'address', 'role'];
}
