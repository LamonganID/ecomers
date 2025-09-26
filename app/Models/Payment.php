<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $fillable = ['order_id', 'amount', 'method', 'status', 'transaction_id', 'paid_at'];
    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Orders::class);
    }
}
