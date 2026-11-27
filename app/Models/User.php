<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Rol con el que el superadmin está "actuando" (ver ApplyActingRole).
     * Nunca se guarda en la base de datos.
     */
    public $actingRoleId = null;

    protected $canSwitchRoleCache = null;

    protected static function booted()
    {
        static::saving(function (User $user) {
            if ($user->actingRoleId) {
                $user->role_id = $user->getOriginal('role_id');
            }
        });

        static::saved(function (User $user) {
            if ($user->actingRoleId) {
                $user->role_id = $user->actingRoleId;
                $user->unsetRelation('role');
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name','last_name','username', 'avatar', 'email', 'password', 'provider', 'provider_id', 'role_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    

    public function allPermissions()
    {
        return $this->role()->with('permissions')->get()->map(function ($item) {
            return $item->permissions->pluck('id');
        })->flatten();
    }

    /*
    |--------------------------------------------------------------------------
    | ACL
    |--------------------------------------------------------------------------
    */

    /**
     * Determine if the user may perform the given permission.
     *
     * @param  Permission $permission
     * @return boolean
     */
    public function hasPermission(Permission $permission)
    {
        return $this->hasRole($permission->roles);
    }

     /**
     * Determine if the user has the given role.
     *
     * @param  mixed $role
     * @return boolean
     */
    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->role->key_name == $role;
        }

        if ($role instanceof Role) {
            return $this->role->is($role);
        }

        return $role->contains($this->role);
    }

   /**
     * Determine if logged user has "superadmin" role.
     *
     * @return boolean
     */
    public function isSuperAdmin() {
        return $this->hasRole('superadmin');
    }

    /**
     * Solo quien es superadmin en la base de datos (su rol real, no el
     * rol con el que esté "actuando") puede cambiar de rol.
     */
    public function canSwitchRole()
    {
        if ($this->canSwitchRoleCache === null) {
            $this->canSwitchRoleCache = Role::whereKey($this->getOriginal('role_id'))
                ->where('key_name', 'superadmin')
                ->exists();
        }

        return $this->canSwitchRoleCache;
    }

    public function isAdmin() {
        return $this->hasRole('admin');
    }

    public function isCustomer() {
        return $this->hasRole('customer');
    }

    public function isEmployee() {
        return $this->hasRole('employee');
    }


    

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the section that owns the role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the links that belong to the product.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'user_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class)->withTrashed();
    }

    public function sellerInventoryAssignments()
    {
        return $this->hasMany(
            SellerInventoryAssignment::class,
            'seller_id'
        );
    }

}
