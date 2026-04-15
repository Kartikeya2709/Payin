<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MerchantLedger;
use App\Models\MerchantPayin;
use App\Models\Merchant;
use App\Jobs\LedgerJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProcessWalletRefunds extends Command
{
    protected $signature = 'wallet:process-refunds 
                          {--chunk=100 : Size of chunks to process at a time}
                          {--date= : Process refunds for specific date (format: Y-m-d). Defaults to today}';
    protected $description = 'Process wallet refunds for failed transactions';

    public function handle()
    {
        $this->info('Starting wallet refund processing...');
        $chunkSize = $this->option('chunk');
        
        // Process date parameter
        $date = $this->option('date');
        if ($date) {
            try {
                $processDate = \Carbon\Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
                if ($processDate->isFuture()) {
                    $this->error('Cannot process refunds for future date');
                    return 1;
                }
            } catch (\Exception $e) {
                $this->error('Invalid date format. Please use Y-m-d (e.g., 2025-08-28)');
                return 1;
            }
        } else {
            $processDate = now()->startOfDay();
        }
        
        Log::info('Wallet refund process started', [
            'chunk_size' => $chunkSize,
            'process_date' => $processDate->toDateString(),
            'is_historical' => $processDate->isToday() ? 'No' : 'Yes'
        ]);

        try {
            $totalProcessed = 0;
            $totalSkipped = 0;
            $totalAmountRefunded = 0;
            $startTime = microtime(true);

            // Process refunds in chunks
            MerchantLedger::where('ref_type', 'PAYIN')
                ->where('return_status', 0)
                ->whereDate('created_at', $processDate)
                ->chunkById($chunkSize ?? 100, function($ledgers) use (&$totalProcessed, &$totalSkipped, &$totalAmountRefunded) {
                    $chunkSize = $ledgers->count();
                    Log::info('Processing new chunk', ['size' => $chunkSize]);
                    
                    // Group ledgers by merchant for efficiency
                    foreach($ledgers->groupBy('merchant_id') as $merchantId => $merchantLedgers) {
                        $this->info("Processing merchant ID: {$merchantId} with {$merchantLedgers->count()} transactions");
                        $result = $this->processRefundsForMerchant($merchantId, $merchantLedgers);
                        $totalProcessed += $result['processed'];
                        $totalSkipped = ($totalSkipped ?? 0) + $result['skipped'];
                        $totalAmountRefunded += $result['amount'];
                    }
                });

            $executionTime = round(microtime(true) - $startTime, 2);
            $this->info("Refund processing completed. Processed {$totalProcessed} transactions (Skipped: {$totalSkipped}) in {$executionTime} seconds");
            $this->info("Total amount refunded: " . number_format($totalAmountRefunded, 2));
            
            Log::info('Wallet refund process completed', [
                'total_processed' => $totalProcessed,
                'total_skipped' => $totalSkipped,
                'total_amount_refunded' => $totalAmountRefunded,
                'execution_time_seconds' => $executionTime,
                'average_time_per_transaction' => $totalProcessed > 0 ? round($executionTime / $totalProcessed, 4) : 0
            ]);

        } catch (\Exception $e) {
            $this->error("Error processing refunds: {$e->getMessage()}");
            Log::error('Refund processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    private function processRefundsForMerchant($merchantId, $ledgers)
    {
        $processedCount = 0;
        $totalAmount = 0;
        $skippedCount = 0;
        $skippedAmount = 0;
        $startTime = microtime(true);

        Log::info('Starting merchant refund processing', [
            'merchant_id' => $merchantId,
            'total_ledgers' => $ledgers->count()
        ]);

        DB::beginTransaction();
        try {
            foreach($ledgers as $ledger) {
                // Get corresponding payin transaction
                $payin = MerchantPayin::find($ledger->ref_id);
                
                // Skip if payin not found or already processed
                // The calculation will change when the transaction timeout implementation done
                if (!$payin || in_array(strtolower($payin->status), ['success'])) {
                    $skippedCount++;
                    $skippedAmount += $ledger->total_amount;
                    $reason = !$payin ? 'payin_not_found' : 'already_successful';
                    Log::info('Skipping transaction', [
                        'merchant_id' => $merchantId,
                        'ledger_id' => $ledger->id,
                        'payin_id' => $ledger->ref_id,
                        'amount' => $ledger->total_amount,
                        'reason' => $reason
                    ]);
                    continue;
                }

                // Create individual refund ledger entry
                LedgerJob::dispatch('DEBIT', [
                    'merchant_id' => $merchantId,
                    'amount' => $ledger->total_amount,
                    'purpose' => 'Payin Charge Return - ' . $payin->merchant_reference_id,
                    'ref_id' => $payin->id,
                    'ref_type' => 'RETURN_ON_PAYIN_FAILED',
                    'original_ledger_id' => $ledger->id
                ])->onQueue('ledger-jobs');

                // Update statuses
                $ledger->update(['return_status' => 1]);
                $payin->update(['return_status' => 1]);

                // Add amount back to merchant wallet
                Merchant::Wallet($merchantId)->add($ledger->total_amount);

                Log::info('Refund processed', [
                    'merchant_id' => $merchantId,
                    'payin_id' => $payin->id,
                    'amount' => $ledger->total_amount,
                    'reference' => $payin->merchant_reference_id,
                    'status' => $payin->status
                ]);

                $processedCount++;
                $totalAmount += $ledger->total_amount;
            }

            $executionTime = round(microtime(true) - $startTime, 2);
            
            Log::info('Merchant refund batch completed', [
                'merchant_id' => $merchantId,
                'processed_count' => $processedCount,
                'skipped_count' => $skippedCount,
                'total_amount_refunded' => $totalAmount,
                'total_amount_skipped' => $skippedAmount,
                'execution_time_seconds' => $executionTime,
                'avg_time_per_transaction' => $processedCount > 0 ? round($executionTime / $processedCount, 4) : 0
            ]);

            DB::commit();
            
            return [
                'processed' => $processedCount,
                'skipped' => $skippedCount,
                'amount' => $totalAmount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process merchant refunds', [
                'merchant_id' => $merchantId,
                'processed_before_error' => $processedCount,
                'skipped_before_error' => $skippedCount,
                'total_amount_before_error' => $totalAmount,
                'total_skipped_before_error' => $skippedAmount,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'processed' => $processedCount,
                'skipped' => $skippedCount,
                'amount' => $totalAmount
            ];
        }
    }
}
