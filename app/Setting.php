<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'password_link_expire', 'created_at', 'updated_at','created_by','updated_by'
    ];
	
	
}
