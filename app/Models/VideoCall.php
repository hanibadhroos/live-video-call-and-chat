<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoCall extends Model
{
    use HasFactory;

    protected $keyType  = 'string';
    public $incrementing = false;

    protected $fillable = ['room_id', 'caller_id', 'receiver_id'];

    public function chatRoom(){
        return $this->belongsTo(chatRoom::class);
    }

    public function caller()
    {
        return $this->belongsTo(User::class, 'caller_id');
    }

    public function reciever()
    {
        return $this->belongsTo(User::class, 'reciever_id');
    }

    
}
