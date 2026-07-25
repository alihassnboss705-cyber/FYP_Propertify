<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'address',
        'photo',
        'password',
        'role',
        'status',
        'credit',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Permission Methods (same rakhe)
    public static function getpermissionGroups(){
        return DB::table('permissions')->select('group_name')->groupBy('group_name')->get();
    }

    public static function getpermissionByGroupName($group_name){
        return DB::table('permissions')->select('name', 'id')->where('group_name', $group_name)->get();
    }

    public static function roleHasPermissions($role, $permissions){
        foreach($permissions as $permission){
            if (!$role->hasPermissionTo($permission->name)) {
                return false;
            }
        }
        return true;
    }
}