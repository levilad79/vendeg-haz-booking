<?php

namespace App\Livewire\Calendar;

use Livewire\Component;
use App\Models\{Room, Booking, BlackoutDate};
use Illuminate\Support\Carbon;

class Month extends Component
{
    public ?int $room_id = null;
    public int $year; public int $month;

    public function mount($room_id = null, $year = null, $month = null): void
    {
        $today = Carbon::today();
        $this->room_id = $room_id ?? Room::query()->value('id');
        $this->year = (int)($year ?? $today->year);
        $this->month = (int)($month ?? $today->month);
    }

    public function prev(): void { $d = Carbon::create($this->year, $this->month, 1)->subMonth(); $this->year=$d->year; $this->month=$d->month; }
    public function next(): void { $d = Carbon::create($this->year, $this->month, 1)->addMonth(); $this->year=$d->year; $this->month=$d->month; }

    public function matrix(): array
    {
        $first = Carbon::create($this->year, $this->month, 1);
        $start = $first->copy()->startOfWeek(Carbon::MONDAY);
        $end = $first->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $days = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $days[] = $d->copy();
        }
        return array_chunk($days, 7);
    }

    public function dayStatus(Carbon $day): string
    {
        $today = Carbon::today();
        if ($day->lt($today)) return 'past';
        if (!$this->room_id) return 'free';

        $date = $day->toDateString();
        $black = BlackoutDate::where('room_id',$this->room_id)
            ->where('start_date','<=',$date)->where('end_date','>=',$date)->exists();
        if ($black) return 'blackout';

        $booked = Booking::where('room_id',$this->room_id)
            ->where('status','!=','cancelled')
            ->where('check_in','<=',$date)
            ->where('check_out','>', $date)
            ->exists();
        return $booked ? 'booked' : 'free';
    }

    public function render()
    {
        $room = $this->room_id ? Room::find($this->room_id) : null;
        $weeks = $this->matrix();
        return view('livewire.calendar.month', compact('room','weeks'));
    }
}
