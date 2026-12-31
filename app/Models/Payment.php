<?php

namespace App\Models;

use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'submission_id', 'event_id', 'client_name', 'package_name', 'theme_name', 'paid_on', 'amount', 'note',
    ];

    protected $casts = ['paid_on' => 'date', 'amount' => 'integer'];
}
