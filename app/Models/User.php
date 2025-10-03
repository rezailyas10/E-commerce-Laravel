<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'roles',
        'store_name',
        'categories_id',
        'store_status',
        'address_one',
        'address_two',
        'province_id',
        'regencies_id',
        'district_id',
        'village_id',
        'zip_code',
        'country',
        'phone_number',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function category(){
        return $this->belongsTo(Category::class,'categories_id','id');
    }
    public function province(){
        return $this->belongsTo(Province::class,'province_id','id');
    }
    public function regency(){
        return $this->belongsTo(Regency::class,'regencies_id','id');
    }
    public function district(){
        return $this->belongsTo(District::class,'district_id','id');
    }
    public function village(){
        return $this->belongsTo(Village::class,'village_id','id');
    }
}
