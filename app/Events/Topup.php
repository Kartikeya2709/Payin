<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Notifications;
use Carbon\Carbon;
use App\Models\Merchant;

class Topup implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $topup;
    public $title;
    public $message;
    public $at;
    public $id;
    public $ref_id;
    /**
     * Create a new event instance.
     */
    public function __construct($topup) {
        $merchant = Merchant::find($topup->user_id);
        $this->topup = $topup;
        $this->title = 'Topup Request';
        $this->message = "Topup request for amount <b class='text-primary'>₹ ".$topup->amount."</b> received from <b class='text-primary'>".$merchant->name."</b> Reference ID: <b class='text-primary'>#".$topup->reference_id."</b>";
        $this->at = Carbon::parse(now())->diffForHumans();
        $notification  = new Notifications();
        $notification->user_id = $this->topup->user_id;
        $notification->ref_id = $this->ref_id = $this->topup->id;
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
    public function broadcastOn()
    {
        return ['topup-channel'];
    }

    public function broadcastAs()
    {
        return 'topup-request-updated';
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
