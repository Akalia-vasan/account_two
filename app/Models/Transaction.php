<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function sell_lines()
    {
        return $this->hasMany(\App\Models\TransactionSellLine::class, 'transaction_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\ContactLedger::class, 'account_id');
    }
    public function payment_lines()
    {
        return $this->hasMany(\App\Models\TransactionPayment::class, 'transaction_id')->where('type', 'sell');
    }

    public function delivery_lines()
    {
        return $this->hasMany(\App\Models\DeliveryNoteLine::class, 'transaction_id');
    }

     public function manu_lines()
    {
        return $this->hasMany(\App\Models\ManufactureLine::class, 'transaction_id');
    }

    public function lines_of_purchase()
    {
        return $this->hasMany(\App\Models\TransferPurchaseLine::class, 'transaction_id');
    }

    public function lines_of_production()
    {
        return $this->hasMany(\App\Models\MasterRollOutLine::class, 'transaction_id');
    }

    public function lines_of_goods()
    {
        return $this->hasMany(\App\Models\FinishedGood::class, 'transaction_id');
    }
    public function lines_of_waste()
    {
        return $this->hasMany(\App\Models\ManuWaste::class, 'transaction_id');
    }

    public function lines_of_loose()
    {
        return $this->hasMany(\App\Models\ManuLooseStock::class, 'transaction_id');
    }

    public function lines_of_pack()
    {
        return $this->hasMany(\App\Models\ManuPackaging::class, 'transaction_id');
    }

    public function lines_of_mix()
    {
        return $this->hasMany(\App\Models\MaterialMix::class, 'transaction_id');
    }

    public function lines_of_roll()
    {
        return $this->hasMany(\App\Models\MasterRoll::class, 'transaction_id');
    }

    public function lines_spool()
    {
        return $this->hasMany(\App\Models\RollData::class, 'transaction_id');
    }

    public function store()
    {
        return $this->belongsTo(\App\Models\Store::class, 'store_id');
    }

    public function rep()
    {
        return $this->belongsTo(\App\Models\Representative::class, 'rep_id');
    }

    public function stock_adjustment_lines()
    {
        return $this->hasMany(\App\Models\StockAdjustmentLine::class, 'transaction_id');
    }

    public function deStore()
    {
        return $this->belongsTo(\App\Models\Store::class, 'deliver_store_id');
    }

    public function return_lines()
    {
        return $this->hasMany(\App\Models\SaleReturnLine::class, 'transaction_id');
    }

    public function transfer_roll_data()
    {
        return $this->hasMany(\App\Models\TransferRollData::class, 'transfer_id');
    }

    public function sales_roll_data()
    {
        return $this->hasMany(\App\Models\SaleRollData::class, 'transaction_id');
    }
}
