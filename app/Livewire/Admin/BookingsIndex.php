<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Booking;

#[Layout('layouts.app')]
class BookingsIndex extends Component
{
    public $status = 'all';

    public function setStatus($s) { $this->status = $s; }

    public function render()
    {
        $q = Booking::with('room')->latest();
        if ($this->status !== 'all') $q->where('status',$this->status);
        $bookings = $q->paginate(20);
        return view('livewire.admin.bookings-index', compact('bookings'));
    }
}
