<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Profile extends Model
{
    use HasFactory,HasApiTokens;


    public $timestamps = false;

    protected $fillable=[
        'name',
        'email',
        'phone',
        'image',
        'password'
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

}
