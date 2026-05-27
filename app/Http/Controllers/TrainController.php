<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainController extends Controller
{
    /**
     * Show intercity train booking page with stations from database.
     */
    public function intercity()
    {
        $stations = DB::table('stations')
                      ->select('station_id as code', 'station_name as name', 'city')
                      ->orderBy('station_name')
                      ->get();

        return view('train.intercity', compact('stations'));
    }

    /**
     * Show local train booking page with stations from database.
     */
    public function local()
    {
        $stations = DB::table('stations')
                      ->select('station_id as code', 'station_name as name', 'city')
                      ->orderBy('station_name')
                      ->get();

        return view('train.Local', compact('stations'));
    }

    /**
     * Show commuter train booking page.
     */
    public function commuter()
    {
        return view('train.commuter');
    }

    /**
     * Show search page
     */
    public function search(Request $request)
    {
        $type = $request->input('type', 'Local');
        $departure = $request->input('dep');
        $destination = $request->input('dest');
        $date = $request->input('date');
        $pax = $request->input('pax', 1);

        // Fetch schedules from database
        $schedules = DB::table('schedules')
            ->where('train_type', $type)
            ->where(function($query) use ($departure, $destination) {
                // Match schedules where departure/arrival contains the station name
                if ($departure) {
                    $query->where('Departure_Station', 'like', '%' . $departure . '%');
                }
                if ($destination) {
                    $query->where('Arrival_Station', 'like', '%' . $destination . '%');
                }
            })
            ->orderBy('Departure_Time')
            ->get()
            ->map(function($sch) {
                // Calculate duration
                $dep = \Carbon\Carbon::parse($sch->Departure_Time);
                $arr = \Carbon\Carbon::parse($sch->Arrival_Time);
                $diffMinutes = $dep->diffInMinutes($arr);
                $hours = floor($diffMinutes / 60);
                $mins = $diffMinutes % 60;
                
                return (object)[
                    'id' => $sch->Schedule_ID,
                    'number' => $sch->Train_Number,
                    'name' => $sch->train_name ?? $sch->Train_Number,
                    'dep' => substr($sch->Departure_Time, 0, 5),
                    'arr' => substr($sch->Arrival_Time, 0, 5),
                    'duration' => ($hours > 0 ? "{$hours}j " : '') . "{$mins}m",
                    'price' => number_format($sch->Price_Per_Seat, 0, ',', '.'),
                    'price_raw' => $sch->Price_Per_Seat,
                ];
            });

        return view('train.search', compact('schedules', 'type', 'departure', 'destination', 'date', 'pax'));
    }

    /**
     * Show seats selection page with dynamic availability
     */
    public function seats(Request $request)
    {
        $trainNo = $request->input('train_no');
        $date = $request->input('date');

        // Cari schedule ID berdasarkan train number (optional, tapi lebih akurat jika ada)
        // Disini kita asumsi mencari berdasarkan Train_Number di tabel schedules
        $schedule = DB::table('schedules')->where('Train_Number', $trainNo)->first(); // Note: train_no parameter from search might be ID or Number
        // Jika train_no dari search adalah ID, gunakan where('Schedule_ID', $trainNo)

        // Ambil kursi yang sudah terbooking/blocked pada tanggal tersebut
        $occupiedSeats = [];
        
        if ($schedule && $date) {
            $occupiedSeats = DB::table('tickets')
                ->where('schedule_id', $schedule->Schedule_ID)
                ->where('booking_date', $date)
                ->whereIn('status', ['booked', 'blocked'])
                ->pluck('seat_number')
                ->toArray();
        }

        return view('train.seats', compact('occupiedSeats'));
    }
}
