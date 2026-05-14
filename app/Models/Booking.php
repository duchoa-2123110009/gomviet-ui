<?php
// app/Models/Booking.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'workshop_id','customer_name','customer_phone','customer_email',
        'seats','status','total_amount','payment_status','note'
    ];
     protected static function booted()
    {
        static::creating(function ($booking) {
            $workshop = Workshop::find($booking->workshop_id);
            if ($workshop) {
                $booking->total_amount = $workshop->price * $booking->seats;
            }
        });

        static::updating(function ($booking) {
            $workshop = Workshop::find($booking->workshop_id);
            if ($workshop) {
                $booking->total_amount = $workshop->price * $booking->seats;
            }
        });
    }

    public function workshop() {
        return $this->belongsTo(Workshop::class);
    }
}