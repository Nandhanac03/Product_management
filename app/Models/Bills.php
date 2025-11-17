<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bills extends Model
{
    //
    protected $fillable =['bill_no','bill_amount','paid_amount','payment_status'];
}
