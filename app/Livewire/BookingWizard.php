<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{Room, Booking};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingWizard extends Component
{
    public int $step = 1;
    public $rooms;
    public $room_id;
    public $check_in;
    public $check_out;
    public $guests = 1;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $total_price = 0;

    public function mount() { $this->rooms = Room::orderBy('name')->get(); }

    public function rules() { return [
        'room_id' => 'required|exists:rooms,id',
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',
        'guests' => 'required|integer|min:1',
        'first_name' => 'required|string|min:2',
        'last_name' => 'required|string|min:2',
        'email' => 'required|email',
        'phone' => 'nullable|string',
    ];}

    public function updated($prop) {
        if (in_array($prop, ['room_id','check_in','check_out','guests'])) {
            $this->calculatePrice();
        }
    }

    public function calculatePrice(): void {
        if (!$this->room_id || !$this->check_in || !$this->check_out) { $this->total_price = 0; return; }
        $room = Room::find($this->room_id);
        $nights = Carbon::parse($this->check_in)->diffInDays(Carbon::parse($this->check_out));
        if ($nights <= 0) { $this->total_price = 0; return; }
        $this->total_price = $nights * $room->base_price;
    }

    public function checkAvailability(): bool {
        if (!$this->room_id || !$this->check_in || !$this->check_out) return false;
        $ci = Carbon::parse($this->check_in)->toDateString();
        $co = Carbon::parse($this->check_out)->toDateString();

        $overlap = Booking::where('room_id', $this->room_id)
            ->where('status','!=','cancelled')
            ->where(function($q) use($ci,$co){
                $q->whereBetween('check_in', [$ci,$co])
                  ->orWhereBetween('check_out', [$ci,$co])
                  ->orWhere(function($q2) use($ci,$co){ $q2->where('check_in','<=',$ci)->where('check_out','>=',$co); });
            })->exists();

        $bl = Room::find($this->room_id)->blackouts()
            ->where(function($q) use($ci,$co){
                $q->whereBetween('start_date', [$ci,$co])
                  ->orWhereBetween('end_date', [$ci,$co])
                  ->orWhere(function($q2) use($ci,$co){ $q2->where('start_date','<=',$ci)->where('end_date','>=',$co); });
            })->exists();

        return !$overlap && !$bl;
    }

    public function next() {
        if ($this->step === 1) {
            $this->validateOnly('room_id');
            $this->validateOnly('check_in');
            $this->validateOnly('check_out');
            if (!$this->checkAvailability()) {
                $this->addError('check_in', 'A kiválasztott időszak nem elérhető.');
                return;
            }
            $this->calculatePrice();
        }
        $this->step++;
    }

    public function back() { $this->step = max(1, $this->step - 1); }

    public function submit() {
        $this->validate();
        if (!$this->checkAvailability()) { $this->addError('check_in','Időközben lefoglalták ezt az időszakot.'); return; }

        DB::transaction(function(){
            Booking::create([
                'room_id' => $this->room_id,
                'check_in' => $this->check_in,
                'check_out' => $this->check_out,
                'guests' => $this->guests,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'total_price' => $this->total_price,
                'status' => 'pending',
            ]);
        });

        session()->flash('ok','Köszönjük! Foglalási igényedet rögzítettük. Hamarosan visszaigazoljuk.');
        return redirect()->route('booking');
    }

    public function render() { return view('livewire.booking-wizard'); }
}
