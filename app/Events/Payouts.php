<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use App\Models\Notifications;
use Carbon\Carbon;
use App\Models\Merchant;
class Payouts implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $payout;
    public $title;
    public $message;
    public $at;
    public $id;
    public $ref_id;
    /**
     * Create a new event instance.
     */
    public function __construct($payout) {
        $merchant = Merchant::find($payout->user_id);
        $this->payout = $payout;
        $this->title = 'Payout Request';
        $this->message = "Payout request for amount <b class='text-primary'>₹ ".$payout->amount."</b> received from <b class='text-primary'>".$merchant->name."</b> Reference ID: <b class='text-primary'>#".$payout->reference_id."</b>";
        $this->at = Carbon::parse(now())->diffForHumans();
        $notification  = new Notifications();
        $notification->user_id = $this->payout->user_id;
        $notification->ref_id = $this->ref_id = $this->payout->id;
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
        return ['payout-channel'];
    }

    public function broadcastAs()
    {
        return 'payout-request-updated';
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
