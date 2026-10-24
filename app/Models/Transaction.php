<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Model;
use App\Facades\Gateway;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Admin\TransactionTable;

class Transaction extends Model {

    use SoftDeletes;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'data' => 'array',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function getPaymentMethodAttribute($paymentMethod) {
        return Gateway::get($paymentMethod)->label ?? 'My Fatoorh';
    }

    public function table() {
        return new TransactionTable($this->newQuery());
    }

}
