<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;
use App\Models\Notifications;
use App\Models\Merchant;

class NotificationsToAdmin implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $title;
    public $message;
    public $at;
    public $id;
    public $user_id;
    public $ref_id;
    /**
     * Create a new event instance.
     */
    public function __construct($data) {
        $this->user_id = $data->user_id;
        $merchant = Merchant::find($data->user_id);
        $this->title = $data->title;
        if($this->title == "IP Request") {
            $this->message = "New IP <b class='text-primary'>(".$data->reference.")</b> request has been received from merchant <b class='text-primary'>".$data->merchant_name."</b>.";
        } else if($this->title == "Webhook Request") {
            $this->message = "New Webhook <b class='text-primary'>(".$data->reference.")</b> request has been received from merchant <b class='text-primary'>".$data->merchant_name."</b>.";
        } 
        $this->at = Carbon::parse(now())->diffForHumans();
        $notification  = new Notifications();
        $notification->user_id =  $this->user_id;
        $notification->ref_id = $this->ref_id = $data->id;
        $notification->title = $this->title;
        $notification->message = $this->message;
        $notification->created_at = $this->at;
        $notification->group = "admin";
        $notification->save();
        $this->id = $notification->id;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return ['admin-notification'];
    }

    public function broadcastAs()
    {
        return 'notification';
    }
    public function broadcastWith() {
        return [
            'id' => $this->id,
            'ref_id' => $this->ref_id,
            'title' => $this->title,
            'message' => $this->message,
            'at' => $this->at,
        ];
    }
}
