<?php

namespace App\Jobs;

use App\Services\ProcessMerchantCallback;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessMerchantCallbackJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */

    protected $data;
    protected $event;

    protected $processMerchantCallbackService;

    public function __construct($data, $event)
    {
        $this->data = $data;
        $this->event = $event;
        $this->processMerchantCallbackService = new ProcessMerchantCallback();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->processMerchantCallbackService->process($this->data, $this->event);
        
    }
}
