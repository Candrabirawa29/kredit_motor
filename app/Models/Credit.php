<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'motor_id',
        'tenor_months',
        'motor_price',
        'down_payment',
        'loan_amount',
        'monthly_installment',
        'paid_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
