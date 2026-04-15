<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\WebhookApiLogs;

class LogWebhookApiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $logData;

    /**
     * Create a new job instance.
     */
    public function __construct(array $logData)
    {
        $this->logData = $logData;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = $this->logData;
        $data['webhook_type'] = $data['webhook_type'] ?? 'Unknown';
        $data['request_body'] = json_encode($data['request_body']);
        $data['headers'] = json_encode($data['headers']);
        $data['user_agent'] = json_encode($data['user_agent']);
        WebhookApiLogs::create($data);
    }
}
