<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $fillable = [

        'name',
        'mobile',
        'email',
        'address',

        'customer_adhar_no',

        'model_name',
        'model_brand_name',
        'model_colour',

        'engine_no',
        'chassi_no',

        'battery_serial_code',
        'controller_number',

        'purchase_date',

        'under_warranty',
        'total_km_covered',
        'status',
        'customer_id'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'under_warranty' => 'boolean',
        'total_km_covered' => 'integer'
    ];
    
    public function services()
{
    return $this->hasMany(Service::class);
}
}
