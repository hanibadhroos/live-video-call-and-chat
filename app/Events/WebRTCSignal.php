<?php

namespace App\Events;

// app/Events/WebRTCSignal.php

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class WebRTCSignal implements ShouldBroadcast
{
    public $receiverId;
    public $type;
    public $data;

    public function __construct($receiverId, $type, $data)
    {
        $this->receiverId = $receiverId;
        $this->type = $type;
        $this->data = $data;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('video-call.' . $this->receiverId);
    }

    public function broadcastWith()
    {
        return [
            'type' => $this->type,
            'data' => $this->data,
        ];
    }
}
