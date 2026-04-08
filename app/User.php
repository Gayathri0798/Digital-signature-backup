<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];
	protected $primaryKey = 'id';


    protected $fillable = [
        'name', 'email', 'user_type', 'phone', 'company','password', 'status','created_by','password_count', 'password_changed_at',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
	
	/**
     * Add a mutator to ensure hashed passwords
     */
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }
	
	public function roles()
	{
	  return $this->belongsToMany(Role::class);
	}
	
	public function authorizeRoles($roles)
	{
	  if (is_array($roles)) {
		  return $this->hasAnyRole($roles) || 
				 abort(401, 'This action is unauthorized.');
	  }
	  return $this->hasRole($roles) || 
			 abort(401, 'This action is unauthorized.');
	}
	/**
	* Check multiple roles
	* @param array $roles
	*/
	public function hasAnyRole($roles)
	{
	  return null !== $this->roles()->whereIn('name', $roles)->first();
	}
	/**
	* Check one role
	* @param string $role
	*/
	public function hasRole($role)
	{
	  return null !== $this->roles()->where('name', $role)->first();
	}
	
	public function isAuthorized($object, $operation)
    {
        return DB::table('role_permissions')
            ->where('object', $object)
            ->where('operation', $operation)
            ->join('role_user', 'role_user.role_id', '=', 'role_permissions.role_id')
            ->where('role_user.user_id', $this->id)
            ->exists();
    }

}
