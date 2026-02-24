<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'amount',
        'type',
        'reference',
        'category',
        'description',
        'transaction_date'
    ];
    
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }  
}
