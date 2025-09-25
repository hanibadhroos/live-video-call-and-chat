<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RandomSearchQueue extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'status', 'matched_with'];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
