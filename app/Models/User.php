<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'iduser';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'idrole',
    ];

    protected $hidden = [
        'password',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'idrole', 'idrole');
    }

    public function marginPenjualan(): HasMany
    {
        return $this->hasMany(MarginPenjualan::class, 'iduser', 'iduser');
    }

    public function isSuperAdmin()
    {
        return $this->idrole == 1;
    }

    public function isAdmin()
    {
        return $this->idrole == 2;
    }

    public function getRouteKeyName(): string
    {
        return 'iduser';
    }
}
