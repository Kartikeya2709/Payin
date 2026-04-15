<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Merchant;
use Illuminate\Support\Str;

class LedgerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $ledger_data;
    protected $ledger_type;
    /**
     * Create a new job instance.
     */
    public function __construct($ledger_type, $ledger_data)
    {
        $this->ledger_data = $ledger_data;
        $this->ledger_type = $ledger_type ?? null;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {   
        $ref_id = @$this->ledger_data['ref_id'] ?? null;
        $ref_type = @$this->ledger_data['ref_type'] ?? null;
        $purpose = @$this->ledger_data['purpose'] ?? null;
        // if($ref_type && !in_array($ref_type, ['PAYOUT', 'TOPUP', 'RETURN_ON_PAYOUT_FAILED', 'WALLET_TRANSFER', 'REVERSED_WALLET'])) {
        if($ref_type && !in_array($ref_type, ['PAYIN', 'TOPUP', 'RETURN_ON_PAYIN_FAILED', 'WALLET_TRANSFER', 'REVERSED_WALLET'])) {
            throw new Exception("ref_type not allowed");
        }
        if($this->ledger_type && !in_array($this->ledger_type, ['CREDIT', 'DEBIT', 'NA'])) {
            throw new Exception('ledger_type will be CREDIT, DEBIT, NA');
        }
        Merchant::Ledger($this->ledger_data['merchant_id'])->{Str::lower($this->ledger_type)}($this->ledger_data['amount'], $purpose, $ref_id, $ref_type);
    }
}
