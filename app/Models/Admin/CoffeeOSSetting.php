<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class CoffeeOSSetting extends Model
{
    protected $table = 'coffeeos_settings';

    protected $fillable = [
        'business_name',
        'currency',
        'timezone',
        'receipt_footer',
    ];
}
