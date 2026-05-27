<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Ticket;

class TicketController extends Controller
{
    /**
     * Purchase a ticket using SpoorGo Pay balance.
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'train_type' => 'required|in:intercity,local,commuter',
            'price' => 'required|numeric|min:1000',
            'schedule_id' => 'required|exists:schedules,Schedule_ID',
        ]);

        $user = Auth::user();
        $price = (int) $request->price;

        // Check if balance is sufficient
        if ($user->balance < $price) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Saldo SpoorGo Pay tidak mencukupi'], 422);
            }
            return back()->with('error', 'Saldo SpoorGo Pay tidak mencukupi');
        }

        try {
            DB::transaction(function () use ($user, $request, $price) {
                // Deduct balance
                $user->balance -= $price;
                $user->save();

                // Create ticket with paid status
                // Storing minimal data as per current schema. 
                // In a real app, we'd store full details in a 'bookings' table or extended 'tickets' table.
                Ticket::create([
                    'user_id' => $user->User_ID,
                    'train_type' => $request->train_type,
                    'schedule_id' => $request->schedule_id,
                    'price' => $price,
                    'status' => 'paid',
                    // Using today's date as default if not present, but better to use the selected date if available.
                    // However, request->date might be formatted text. 
                    // To follow user's explicit simple fix request:
                    'booking_date' => now()->format('Y-m-d'),
                    'seat_number' => $request->seats, // Saving the selected seats
                ]);
            });
            
            // Pass all booking details to the invoice view via session
            // Using flash() explicitly if needed, but with() on redirect usually sets it. 
            // For AJAX, we must manually put it in session if we are redirecting client-side.
            $invoiceData = $request->all();
            if(isset($invoiceData['train_type'])) {
                $invoiceData['train_type'] = ucfirst($invoiceData['train_type']);
            }
            session()->flash('invoice_data', $invoiceData);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tiket berhasil dibeli!',
                    'redirect_url' => route('invoice')
                ]);
            }

            return redirect()->route('invoice')->with('invoice_data', $request->all());

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembelian gagal. ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Pembelian gagal. Silakan coba lagi. ' . $e->getMessage());
        }
    }

    /**
     * Show user's tickets.
     */
    public function index()
    {
        $tickets = Ticket::with('schedule')
                         ->where('user_id', Auth::user()->User_ID)
                         ->orderByDesc('created_at')
                         ->get()
                         ->map(function ($t) {
                             return [
                                 'id' => $t->id,
                                 'bookingCode' => 'SGO-' . str_pad($t->id, 6, '0', STR_PAD_LEFT),
                                 'train_name' => $t->schedule->Train_Name ?? 'Unknown',
                                 'train_type' => ucfirst($t->train_type ?? 'General'),
                                 'dep' => $t->schedule->Departure_Station ?? 'Unknown',
                                 'dest' => $t->schedule->Arrival_Station ?? 'Unknown',
                                 'date' => $t->booking_date,
                                 'seats' => $t->seat_number
                             ];
                         });
        
        return view('ticket.myticket', compact('tickets'));
    }
}
