<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id','check_in','check_out','guests','first_name','last_name','email','phone','total_price','status'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out'=> 'date',
    ];

    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
}
