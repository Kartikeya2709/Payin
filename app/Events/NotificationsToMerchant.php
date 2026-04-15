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

class NotificationsToMerchant implements ShouldBroadcast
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
        if($this->title == "IP Approved") {
            $this->message = "Your requested IP <b class='text-primary'>(".$data->reference.")</b> has been <span class='text-primary'>approved</span>. Now you can use it for your transactions.";
        } else if($this->title == "IP Rejected") {
            $this->message = "Your requested IP (".$data->reference.") has been <span class='text-danger'>rejected</span>.";
        } else if($this->title == "Topup Approved") {
            $this->message = "Your requested topup of <b class='text-primary'>₹ ".$data->amount."</b> has been approved with UTR <b class='text-primary'>".$data->reference."</b>. Now you can use it for your transactions.";
        } else if($this->title == "Topup Rejected") {
            $this->message = "Your Topup rejected for amount <b class='text-primary'>₹ ".$data->amount."</b> with UTR ".$data->reference." has been rejected";
        } else if($this->title == "Webhook Approved") {
            $this->message = "Your requested webhook <b class='text-primary'>(".$data->reference.")</b> has been <span class='text-primary'>approved</span>. Now you can use it for your transactions.";
        } else if($this->title == "Webhook Rejected") {
            $this->message = "Your requested webhook (".$data->reference.") has been <span class='text-danger'>rejected</span>.";
        } else if($this->title == "Reversed Wallet") {
            $this->message = "Your wallet reversed with amount Rs. <span class='text-primary'>".$data->amount."</span>.";
        } else {
            $this->message = "----------";
        }
        $this->at = Carbon::parse(now())->diffForHumans();
        $notification  = new Notifications();
        $notification->user_id =  $this->user_id;
        $notification->ref_id = $this->ref_id = $data->id;
        $notification->title = $this->title;
        $notification->message = $this->message;
        $notification->created_at = $this->at;
        $notification->group = "merchant";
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
        return [new PrivateChannel('merchant.' . $this->user_id)];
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
