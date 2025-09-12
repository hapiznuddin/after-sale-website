<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Payment extends Model
{
    protected $table = 'payments';

    protected $guarded = [];

    // protected static function booted()
    // {
    //     static::creating(function ($payment) {
    //         if (Auth::check() && Auth::user()->customer) {
    //             $payment->customer_id = Auth::user()->customer->id;
    //         }
    //     });
    // }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
