<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User; 

class OperatorController extends Controller
{
    /**
     * Menampilkan dashboard operator dengan data ringkasan dan data terbaru dari database.
     */
    public function toggleFaceVerification(Request $request)
    {
        $current = DB::table('settings')->where('key', 'face_verification_active')->value('value');
        $newVal = ($current == '1') ? '0' : '1';
        
        DB::table('settings')->updateOrInsert(
            ['key' => 'face_verification_active'],
            ['value' => $newVal, 'updated_at' => now()]
        );
        
        $status = ($newVal == '1') ? 'ACTIVE' : 'INACTIVE';
        return redirect()->back()->with('success', "Face Verification successfully changed to: $status");
    }

    public function dashboard()
    {
        // ----------------------------------------------------
        // LOGIKA MIDDLEWARE/AUTORISASI IN-CONTROLLER (SEBAGAI BACKUP)
        // ----------------------------------------------------
        
        $email = Auth::user()->Email ?? Auth::user()->attributes['Email'] ?? '';
        
        if (strtolower($email) !== 'operatorspoorgo88@spoorgo.com') {
            // Jika akses ditolak, redirect ke halaman 'home'
            return redirect()->route('home')->with('error', 'Access to operator dashboard denied!');
        }

        // Setting Status
        $faceVerificationActive = DB::table('settings')->where('key', 'face_verification_active')->value('value') == '1';

        // ----------------------------------------------------
        // 1. DATA RINGKASAN (TOTAL COUNTS)
        // ----------------------------------------------------
        
        $totalUsers          = DB::table('users')->count();
        $totalSchedules      = DB::table('schedules')->count();
        $totalSeats          = DB::table('seats')->count();
        $totalJadwalStasiun  = DB::table('jadwal_stasiun')->count();
        $totalOrders         = DB::table('orders')->count();
        $totalPayments       = DB::table('payments')->count();
        $totalPaymentSystems = DB::table('payment_systems')->count();

        // ----------------------------------------------------
        // 2. DATA TERBARU (10 TERAKHIR)
        // ----------------------------------------------------

        // **PERBAIKAN KRUSIAL:** Tambahkan kolom 'PASSWORD' ke dalam select.
        // Kolom User: User_ID, Username, Full_Name, Email, Phone, Is_Active, Created_At, PASSWORD
        $users = DB::table('users')
            ->select('User_ID', 'Username', 'Full_Name', 'Email', 'Phone', 'Is_Active', 'Created_At', 'balance')
            ->orderBy('Full_Name')->get();

        // Kolom Orders: Menggunakan skema yang diyakini ada di database Anda
        // Order_ID, User_ID, Schedule_ID, Seat_ID, Order_Date, Total_Amount, Status
        $recentOrders = DB::table('orders')
            // ASUMSI: Kolom di orders adalah Order_ID, User_ID, Order_Date
            ->select('Order_ID', 'User_ID', 'Order_Date AS created_at') 
            ->latest('Order_Date')->take(10)->get();

        // Kolom Schedules: Mengambil semua kolom terbaru
        // Schedule_ID, Train_Number, Departure_Station, Arrival_Station, Departure_Time, Arrival_Time, Price_Per_Seat, Total_Seats
        $schedules = DB::table('schedules')->latest('Schedule_ID')->take(10)->get();
        
        // Kolom Jadwal Stasiun: Mengambil semua kolom terbaru
        // id, nama_kereta, stasiun_keberangkatan, stasiun_tujuan, jam_keberangkatan, jam_tiba, stasiun_disinggahi
        $jadwalStasiun = DB::table('jadwal_stasiun')->latest('id')->take(10)->get();
        
        // Kolom Payments: Mengambil semua kolom terbaru
        // Payment_ID, Order_ID, Payment_Method, Amount_Paid, Payment_Status, Transaction_ID, Payment_Date, Payment_System_ID
        $payments = DB::table('payments')->latest('Payment_ID')->take(10)->get();

        // ----------------------------------------------------
        // 3. MASTER DATA STASIUN (NEW)
        // ----------------------------------------------------
        $masterStations = DB::table('stations')->orderBy('station_name')->get();

        // ----------------------------------------------------
        // 5. MASTER TRAINS (NEW)
        // ----------------------------------------------------
        $trains = DB::table('trains')->orderBy('name')->get();

        // ----------------------------------------------------
        // 6. PASSING DATA KE VIEW
        // ----------------------------------------------------
        return view('operator.dashboard', compact(
            'totalUsers', 'totalSchedules', 'totalSeats', 'totalJadwalStasiun', 'totalOrders', 'totalPayments', 'totalPaymentSystems',
            'users', 'jadwalStasiun', 'schedules', 'recentOrders', 'masterStations', 'trains', 'faceVerificationActive'
        ));
    }

    // ... (rest of methods) ...

    // MASTER STATION METHODS
    public function storeMasterStation(Request $request)
    {
        $data = [
            'station_id'   => $request->input('station_id'),
            'station_name' => $request->input('station_name'),
            'city'         => $request->input('city'),
            'created_at'   => now(),
            'updated_at'   => now()
        ];
        
        // Basic check for duplication
        if (DB::table('stations')->where('station_id', $data['station_id'])->exists()) {
            return redirect()->back()->with('error', 'Station ID already exists!');
        }

        DB::table('stations')->insert($data);
        return redirect()->back()->with('success', 'Master Station successfully added.');
    }

    public function editMasterStation($id)
    {
        $station = DB::table('stations')->where('id', $id)->first();
        if (!$station) return redirect()->route('operator.dashboard')->with('error', 'Station Not Found');
        return view('operator.edit_master_station', compact('station'));
    }

    public function updateMasterStation(Request $request, $id)
    {
        $data = [
            'station_id'   => $request->input('station_id'),
            'station_name' => $request->input('station_name'),
            'city'         => $request->input('city'),
            'updated_at'   => now()
        ];
        DB::table('stations')->where('id', $id)->update($data);
        return redirect()->route('operator.dashboard')->with('success', 'Master Station successfully updated.');
    }

    public function deleteMasterStation($id)
    {
        DB::table('stations')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Master Station successfully deleted.');
    }

    public function deleteUser($id)
    {
        // Prevent deleting self (Operator)
        $user = DB::table('users')->where('User_ID', $id)->first();
        if ($user && strtolower($user->Email) === 'operatorspoorgo88@spoorgo.com') {
            return redirect()->back()->with('error', 'Cannot delete the main Operator account!');
        }

        DB::table('users')->where('User_ID', $id)->delete();
        return redirect()->back()->with('success', 'User successfully deleted.');
    }

    public function storeSchedule(Request $request)
    {
        // Auto-generate Train Number (Random 4 digits)
        $trainNumber = 'KA-' . rand(1000, 9999);
        
        // Ensure uniqueness (simple check, retry loop ideally but simple for now)
        while(DB::table('schedules')->where('Train_Number', $trainNumber)->exists()) {
             $trainNumber = 'KA-' . rand(1000, 9999);
        }

        $data = [
            'train_type'        => $request->input('train_type', 'Local'),
            'train_name'        => $request->input('train_name'),
            'Train_Number'      => $trainNumber, // Auto-generated
            'Departure_Station' => $request->input('Departure_Station'),
            'Arrival_Station'   => $request->input('Arrival_Station'),
            'Departure_Time'    => $request->input('Departure_Time'), 
            'Arrival_Time'      => $request->input('Arrival_Time'),
            'Price_Per_Seat'    => $request->input('Price_Per_Seat'),
            'Total_Seats'       => 100,
            'created_at'        => now(),
            'updated_at'        => now(),
        ];
        
        DB::table('schedules')->insert($data);
        return redirect()->back()->with('success', 'New schedule added with Train No: ' . $trainNumber);
    }

    // TRAIN MANAGEMENT METHODS
    public function storeTrain(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
        ]);

        DB::table('trains')->insert([
            'name' => $request->name,
            'type' => $request->type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Train successfully added.');
    }

    public function editTrain($id)
    {
        $train = DB::table('trains')->where('id', $id)->first();
        if(!$train) return redirect()->back()->with('error', 'Train not found');
        return view('operator.edit_train', compact('train'));
    }

    public function updateTrain(Request $request, $id)
    {
         DB::table('trains')->where('id', $id)->update([
            'name' => $request->name,
            'type' => $request->type,
            'updated_at' => now(),
        ]);
        return redirect()->route('operator.dashboard')->with('success', 'Train updated.');
    }

    public function deleteTrain($id)
    {
        DB::table('trains')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Train deleted.');
    }

    public function editSchedule($id)
    {
        $schedule = DB::table('schedules')->where('Schedule_ID', $id)->first();
        if (!$schedule) return redirect()->route('operator.dashboard')->with('error', 'Schedule Not Found');
        
        $masterStations = DB::table('stations')->orderBy('station_name')->get();
        return view('operator.edit_schedule', compact('schedule', 'masterStations'));
    }

    public function updateSchedule(Request $request, $id)
    {
        $data = [
            'train_type'        => $request->input('train_type', 'Local'),
            'train_name'        => $request->input('train_name'),
            'Train_Number'      => $request->input('Train_Number'),
            'Departure_Station' => $request->input('Departure_Station'),
            'Arrival_Station'   => $request->input('Arrival_Station'),
            'Departure_Time'    => $request->input('Departure_Time'),
            'Arrival_Time'      => $request->input('Arrival_Time'),
            'Price_Per_Seat'    => $request->input('Price_Per_Seat'),
            'updated_at'        => now(),
        ];
        DB::table('schedules')->where('Schedule_ID', $id)->update($data);
        return redirect()->route('operator.dashboard')->with('success', 'Schedule successfully updated.');
    }

    public function deleteSchedule($id)
    {
        DB::table('schedules')->where('Schedule_ID', $id)->delete();
        return redirect()->route('operator.dashboard')->with('success', 'Schedule successfully deleted.');
    }

    public function storeStation(Request $request)
    {
        $data = [
            'nama_kereta'           => $request->input('nama_kereta'),
            'stasiun_keberangkatan' => $request->input('stasiun_keberangkatan'),
            'stasiun_tujuan'        => $request->input('stasiun_tujuan'),
            'jam_keberangkatan'     => $request->input('jam_keberangkatan'),
            'jam_tiba'              => $request->input('jam_tiba'),
            'stasiun_disinggahi'    => $request->input('stasiun_disinggahi') ?? '-',
            'created_at'            => now(),
            'updated_at'            => now(),
        ];
        
        DB::table('stasiun')->insert($data);
        return redirect()->back()->with('success', 'Station data added.');
    }

    public function manageSeats(Request $request, $scheduleId)
    {
        $date = $request->input('date', date('Y-m-d'));
        $schedule = DB::table('schedules')->where('Schedule_ID', $scheduleId)->first();
        if (!$schedule) return redirect()->back()->with('error', 'Schedule not found');

        $tickets = DB::table('tickets')
            ->where('schedule_id', $scheduleId)
            ->where('booking_date', $date)
            ->get();

        $seats = [];
        foreach ($tickets as $ticket) {
            $seats[$ticket->seat_number] = $ticket->status;
        }

        return view('operator.seat_management', compact('schedule', 'seats', 'date'));
    }

    public function toggleSeat(Request $request)
    {
        $scheduleId = $request->input('schedule_id');
        $date = $request->input('date');
        $seatNumber = $request->input('seat_number');

        $existing = DB::table('tickets')
            ->where('schedule_id', $scheduleId)
            ->where('booking_date', $date)
            ->where('seat_number', $seatNumber)
            ->first();

        if ($existing) {
            if ($existing->status == 'booked') {
                return response()->json(['success' => false, 'message' => 'Cannot block a booked seat']);
            }
            // Unblock (delete ticket)
            DB::table('tickets')->where('id', $existing->id)->delete();
            return response()->json(['success' => true, 'status' => 'available']);
        } else {
            // Block seat
            DB::table('tickets')->insert([
                'schedule_id' => $scheduleId,
                'booking_date' => $date,
                'seat_number' => $seatNumber,
                'status' => 'blocked',
                'user_id' => null, // No user for blocked seats
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return response()->json(['success' => true, 'status' => 'blocked']);
        }
    }

    public function editStation($id)
    {
        $station = DB::table('jadwal_stasiun')->where('id', $id)->first();
        if (!$station) return redirect()->route('operator.dashboard')->with('error', 'Station Data Not Found');
        return view('operator.edit_station', compact('station'));
    }

    public function updateStation(Request $request, $id)
    {
        $data = [
            'nama_kereta'           => $request->input('nama_kereta'),
            'stasiun_keberangkatan' => $request->input('stasiun_keberangkatan'),
            'stasiun_tujuan'        => $request->input('stasiun_tujuan'),
            'jam_keberangkatan'     => $request->input('jam_keberangkatan'),
            'jam_tiba'              => $request->input('jam_tiba'),
            'stasiun_disinggahi'    => $request->input('stasiun_disinggahi') ?? '-',
            'updated_at'            => now()
        ];
        DB::table('jadwal_stasiun')->where('id', $id)->update($data);
        return redirect()->route('operator.dashboard')->with('success', 'Station Data successfully updated.');
    }

    public function scanLogs()
    {
        $logs = DB::table('scan_logs')
            ->leftJoin('users', 'scan_logs.user_id', '=', 'users.User_ID')
            ->select('scan_logs.*', 'users.Full_Name', 'users.Username', 'users.Email')
            ->orderByDesc('scan_logs.created_at')
            ->get(); // Using get() for simple list, paginate if needed later.

        return view('operator.scan_logs', compact('logs'));
    }

    public function destroyLog($id)
    {
        $log = DB::table('scan_logs')->where('id', $id)->first();

        if ($log) {
            // 1. Construct Paths
            $relativePath = $log->image_path;
            
            // Fix potential path issues (e.g. leading slash)
            $cleanPath = ltrim($relativePath, '/\\');
            
            $publicPath = public_path($cleanPath);
            $storagePath = storage_path('app/public/' . $cleanPath);

            \Illuminate\Support\Facades\Log::info("Attempting to delete log ID: {$id}");
            \Illuminate\Support\Facades\Log::info("Target Public Path: {$publicPath}");

            $fileDeleted = false;

            // 2. Try Deleting from Public (scan-upload/...)
            if (\Illuminate\Support\Facades\File::exists($publicPath)) {
                if (\Illuminate\Support\Facades\File::delete($publicPath)) {
                    \Illuminate\Support\Facades\Log::info("Deleted from public: {$publicPath}");
                    $fileDeleted = true;
                } else {
                    \Illuminate\Support\Facades\Log::error("Failed to delete from public: {$publicPath}");
                }
            } 
            // 3. Try Deleting from Storage (if symlinked or stored there)
            elseif (\Illuminate\Support\Facades\File::exists($storagePath)) {
                if (\Illuminate\Support\Facades\File::delete($storagePath)) {
                     \Illuminate\Support\Facades\Log::info("Deleted from storage: {$storagePath}");
                     $fileDeleted = true;
                }
            }
            else {
                \Illuminate\Support\Facades\Log::warning("File not found in public or storage: {$cleanPath}");
            }

            // 4. Force regular unlink if still exists (sometimes File facade acts up on Windows)
            if (!$fileDeleted && file_exists($publicPath)) {
                 @unlink($publicPath);
            }

            // 5. Delete DB record
            DB::table('scan_logs')->where('id', $id)->delete();
        }

        return redirect()->back()->with('success', 'Scan log and file successfully deleted.');
    }

    public function approveFaceVerification($id)
    {
        DB::table('scan_logs')
            ->where('id', $id)
            ->where('type', 'FACE')
            ->update(['qr_result' => 'APPROVED', 'updated_at' => now()]);
            
        return redirect()->back()->with('success', 'Face Verification APPROVED.');
    }

    public function rejectFaceVerification($id)
    {
        DB::table('scan_logs')
            ->where('id', $id)
            ->where('type', 'FACE')
            ->update(['qr_result' => 'REJECTED', 'updated_at' => now()]);
            
        return redirect()->back()->with('success', 'Face Verification REJECTED.');
    }

    public function destroyAllLogs()
    {
        $logs = DB::table('scan_logs')->get();
        $count = 0;

        foreach ($logs as $log) {
            $relativePath = $log->image_path;
            $cleanPath = ltrim($relativePath, '/\\');
            $publicPath = public_path($cleanPath);
            $storagePath = storage_path('app/public/' . $cleanPath);

            $fileDeleted = false;

            if (\Illuminate\Support\Facades\File::exists($publicPath)) {
                if (\Illuminate\Support\Facades\File::delete($publicPath)) {
                    $fileDeleted = true;
                }
            } 
            elseif (\Illuminate\Support\Facades\File::exists($storagePath)) {
                if (\Illuminate\Support\Facades\File::delete($storagePath)) {
                     $fileDeleted = true;
                }
            }

            if (!$fileDeleted && file_exists($publicPath)) {
                 @unlink($publicPath);
            }
            
            $count++;
        }

        DB::table('scan_logs')->truncate(); // Faster than delete() for all

        return redirect()->back()->with('success', "All scan logs ($count records) and files have been deleted.");
    }

    /**
     * Show all users' wallet balances (read-only).
     * Operator access only.
     */
    public function userBalances()
    {
        $email = Auth::user()->Email ?? Auth::user()->attributes['Email'] ?? '';
        
        if (strtolower($email) !== 'operatorspoorgo88@spoorgo.com') {
            return redirect()->route('home')->with('error', 'Access denied!');
        }

        $users = User::select('Full_Name', 'Email', 'balance')
                     ->orderByDesc('balance')
                     ->get();

        return view('operator.user_balances', compact('users'));
    }
}