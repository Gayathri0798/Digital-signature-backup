<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
	use SoftDeletes;

	protected $table = 'roles';

    protected $dates = ['deleted_at'];
    
    protected $fillable = [
        'name', 'description', 'user_type', 'created_at'
    ];
	
    public function users()
	{
	  return $this->belongsToMany(User::class);
	}
	
	public function permissions()
	{
		return $this->hasMany(RolePermission::class, 'role_id', 'id');
	}
	
	public function role()
	{
		return $this->belongsTo(Role::class, 'role_id', 'id');
	}
}
