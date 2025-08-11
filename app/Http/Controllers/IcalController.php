<?php

namespace App\Http\Controllers;

use App\Models\{Room, Booking};
use Illuminate\Http\Response;

class IcalController extends Controller
{
    public function room(Room $room)
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Vendégház//Booking//HU',
        ];

        $bookings = Booking::where('room_id',$room->id)->where('status','!=','cancelled')->get();
        foreach ($bookings as $b) {
            $uid = "booking-{$b->id}@vendeg-haz";
            $lines = array_merge($lines, [
                'BEGIN:VEVENT',
                'UID:'.$uid,
                'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
                'DTSTART;VALUE=DATE:'.$b->check_in->format('Ymd'),
                'DTEND;VALUE=DATE:'.$b->check_out->format('Ymd'),
                'SUMMARY:FOGLALVA – '.$room->name,
                'DESCRIPTION:'.$b->last_name.' '.$b->first_name.' ('.$b->email.')',
                'END:VEVENT',
            ]);
        }
        $lines[] = 'END:VCALENDAR';
        $ics = implode("\r\n", $lines);
        return new Response($ics, 200, ['Content-Type' => 'text/calendar; charset=utf-8']);
    }
}
