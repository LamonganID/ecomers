<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    //
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $table = 'addresses';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'label', 'recipient_name', 'phone', 'address', 'city', 'state', 'zip_code', 'is_default'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
