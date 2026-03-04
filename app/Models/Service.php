<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'customer_id',
        'service_id',
        'technician',
        'description',
        'next_due_date',
        'km_recorded',
        'status'
    ];

    protected $casts = [
        'next_due_date' => 'date',
        'km_recorded' => 'integer'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

   public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
}
}
