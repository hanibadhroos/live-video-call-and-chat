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

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function rooms()
    {
        return $this->belongsToMany(RoomUser::class, 'room_user')->withTimestamps();
    }

    public function videoCalls(){
        return $this->hasMany(VideoCall::class);
    }

    public function blockedUsers()
    {
        return $this->hasMany(Block::class,'blocker_id');
    }

    public function blockedByUsers()
    {
        return $this->hasMany(Block::class, 'blocked_id');
    }

    public function randomQueue()
    {
        return $this->hasOne(RandomSearchQueue::class);
    }
}
