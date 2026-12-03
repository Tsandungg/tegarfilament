<?php

namespace App\Models;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable implements JWTSubject
{
    /**
     * fillable
     * 
     * @var array
     */
    protected $fillable = [
        'image', 'name', 'email', 'password'
    ];

    /**
     * The attribute that should be hidden for serialization.
     * 
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * getJWTIdentifier
     * 
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * getJWTCustomClaims
     * 
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}