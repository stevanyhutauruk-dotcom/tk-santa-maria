<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;
    protected $fillable = ['stevani', '12345', 'santamaria'];
    protected $hidden = ['santamaria'];
    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return ['santamaria' => 'hashed'];
    }
}
