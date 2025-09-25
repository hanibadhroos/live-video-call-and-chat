<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['type','id','created_by','is_active'];


    public function users(){
        return $this->belongsToMany(User::class);
    }

    public function videoCalls()
    {
        return $this->hasMany(VideoCall::class);
    }

}



