<?php

namespace App\Http\Controllers;

use App\Events\UsersUpdated;
use App\Models\User;
use Illuminate\Http\Request;

class ChatRoomController extends Controller
{


    function updateOnlineUsers() {
        $users = User::where('status','online')->get();
        broadcast(new UsersUpdated($users));
    }
}
