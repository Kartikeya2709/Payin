<?php
namespace App\Jobs;

use App\Models\EmailLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class LogSentEmail implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $event;
    protected $refId;
    protected $type;
    protected $group;

    public function __construct($event, $refId = null, $type = null, $group = null)
    {
        $this->event = $event;
        $this->refId = $refId;
        $this->type = $type;
        $this->group = $group;
    }

    public function handle(): void
    {

        $to = is_array($this->event->To) ? json_encode(array_values($this->event->To)) : $this->event->To;
        $cc = is_array($this->event->Cc) ? json_encode(array_values($this->event->Cc)) : $this->event->Cc;
        $bcc = is_array($this->event->Bcc) ? json_encode(array_values($this->event->Bcc)) : $this->event->Bcc;

        $attachments = [];
        // foreach ($message->attachments as $attachment) {
        //     if ($child instanceof \Swift_Attachment || $child instanceof \Symfony\Component\Mime\Part\DataPart) {
        //         $attachments[] = [
        //             'filename' => $child->getFilename(),
        //             'contentType' => $child->getContentType(),
        //         ];
        //     }
        // }
        $body = $this->event->body; 
        if(is_array($body)) {
            $body  = json_encode($body);
        }
        $emailLog = EmailLog::where('ref_id', $this->refId)
            ->where('type', $this->type)
            ->where('group', $this->group)
            ->first();
        if ($emailLog) {    
            $emailLog->update([
                'to' => $to,
                'cc' => $cc,
                'bcc' => $bcc,
                'subject' => $this->event->subject,
                'body' => $body,
                'attachments' => json_encode($attachments),
                'send_status' => 1,
            ]);
        } else {
            $emailLog = new EmailLog();
            $emailLog->ref_id = $this->refId;
            $emailLog->type = $this->type;
            $emailLog->group = $this->group;
            $emailLog->to = $to;
            $emailLog->cc = $cc;
            $emailLog->bcc = $bcc;
            $emailLog->subject = $this->event->subject;
            $emailLog->body = $body;
            $emailLog->attachments = json_encode($attachments);
            $emailLog->send_status = 1;
            $emailLog->save();
        }
    }
}
