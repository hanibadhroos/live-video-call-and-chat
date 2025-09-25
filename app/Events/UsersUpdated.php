<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class UsersUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function broadcastOn()
    {
        return new Channel('online-users');
    }
}
