<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class Merchant extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'wallet_is_active',
        'wallet_activated_at',
        'wallet_deactivated_at',
        'merchant_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'wallet_is_active' => 'boolean',
        'wallet_activated_at' => 'datetime',
        'wallet_deactivated_at' => 'datetime',
    ];

    protected $merchant;
    // merchant, get merchant active api key from merchant api keys
    public function Business()
    {
        return $this->hasOne(MerchantBusinessDetail::class,'merchant_id');
    }
    public function Banks()
    {
        return $this->hasMany(MerchantBankDetail::class,'merchant_id');
    }
    public function activeApiKey()
    {
        return $this->hasOne(MerchantApiKey::class)->where('status', 1);
    }
    public static function balance($id) {
        return self::find($id)->balance;
    }

    public static function walletActive($merchant_id){
        return self::where('wallet_is_active', true)->find($merchant_id);
    }

    public static function Wallet($merchant_id) {
        $instance = new self();
        $instance->merchant = self::find($merchant_id);
        return $instance;
    }
    public static function Ledger($merchant_id) {
        $instance = new self();
        $instance->merchant = self::find($merchant_id);
        return $instance;
    }
    /**
     * wallet credit
     */
    public function add($amount) {
        DB::transaction(function () use ($amount) {
            $this->merchant->lockForUpdate();
            $this->merchant->balance += $amount;
            $this->merchant->save();
        });
    }
    /**
     * wallet debit
     */
    public function deduct($amount) {
        DB::transaction(function () use ($amount) {
            $this->merchant->lockForUpdate();
            $this->merchant->balance -= $amount;
            $this->merchant->save();
        });
    }

    public function credit($amount, $purpose = null, $ref_id = null, $ref_type = null) {
        $merchant_ledger = MerchantLedger::where('merchant_id', $this->merchant->id)->orderBy('id', 'desc')->first();
        $running_balance = $merchant_ledger ? $merchant_ledger->running_balance : 0;
        $merchantLedger_obj = new MerchantLedger();
        $merchantLedger_obj->merchant_id = $this->merchant->id;
        $gst = 0;
        if($ref_type == "PAYOUT") {
            $payouts = MerchantPayin::find($ref_id);
            $trans_amount               = $payouts->amount;
            $charged_amount_with_gst    = $amount - $trans_amount;
            $charged_amount             = $charged_amount_with_gst / (1 + 18/100);
            $gst                        = $merchantLedger_obj->gst =  $charged_amount_with_gst - $charged_amount;
            $merchantLedger_obj->credit             = $amount;
            $merchantLedger_obj->total_amount       = $amount;
            $merchantLedger_obj->running_balance    = $running_balance - ($amount);
        } else {
            $gst = $amount *(18/118);
            $merchantLedger_obj->credit = $amount;
            $merchantLedger_obj->total_amount = $amount;
            $merchantLedger_obj->running_balance = $running_balance - ($amount);
        }
        $merchantLedger_obj->amount = $amount - $gst;
        $merchantLedger_obj->purpose = $purpose;
        $merchantLedger_obj->ref_id = $ref_id;
        $merchantLedger_obj->ref_type = $ref_type;
        $merchantLedger_obj->gst = $gst;
        $merchantLedger_obj->save();
    }
    /**
     * wallet debit
     */
    public function debit($amount, $purpose = null, $ref_id = null, $ref_type = null) {
        $merchant_ledger = MerchantLedger::where('merchant_id', $this->merchant->id)->orderBy('id', 'desc')->first();
        $running_balance = $merchant_ledger ? $merchant_ledger->running_balance : 0;
        $merchantLedger_obj = new MerchantLedger();
        $merchantLedger_obj->merchant_id = $this->merchant->id;
        if($ref_type == "RETURN_ON_PAYOUT_FAILED") {
            MerchantLedger::where('ref_id', $ref_id)->where('ref_type', 'PAYOUT')->update(['return_status' => 1]);
            $payouts = MerchantPayouts::find($ref_id);
            $trans_amount = $payouts->amount;
            $charged_amount_with_gst = $amount - $trans_amount;
            $charged_amount = $charged_amount_with_gst / (1 + 18/100);
            $gst = $merchantLedger_obj->gst =  $charged_amount_with_gst - $charged_amount;
            $merchantLedger_obj->debit = $amount;
            $merchantLedger_obj->amount = $amount - $gst;
            $merchantLedger_obj->total_amount = $amount;

        } else {
            $merchantLedger_obj->gst = null;
            $merchantLedger_obj->debit = $amount;
            $merchantLedger_obj->amount = $amount;
            $merchantLedger_obj->total_amount = $amount;
        }
        $merchantLedger_obj->running_balance = $running_balance + $amount;
        $merchantLedger_obj->purpose = $purpose;
        $merchantLedger_obj->ref_id = $ref_id;
        $merchantLedger_obj->ref_type = $ref_type;
        $merchantLedger_obj->save();
    }
    public static function getDetails($merchant_id) {
        $instance = new self();
        $instance->merchant = self::with('Business')->find($merchant_id);
    } 
    public function payin()
    {
        return $this->hasMany(MerchantPayin::class, 'merchant_id');
    }   

    public function merchantPayinGateways()
    {
        return $this->hasMany(MerchantPayinGateway::class);
    }

    public function payinGateways()
    {
        return $this->belongsToMany(PayinGateway::class, 'merchant_payin_gateways')
            ->withPivot('is_active', 'config')
            ->withTimestamps();
    }
}
