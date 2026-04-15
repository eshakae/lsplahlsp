<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function show($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view("user.booking_detail", compact('schedule'));
    }

    public function order(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $request->validate([
            'total_seats' => 'required|integer|min:1',
        ]);

        // cek stok
        if ($request->total_seats > $schedule->stock) {
            return back()->with('error', 'Stok tidak cukup');
        }

        $total_price = $request->total_seats * $schedule->price;

        // buat booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'total_seats' => $request->total_seats,
            'total_price' => $total_price,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        // kurangi stok
        $schedule->decrement('stock', $request->total_seats);

        // ke halaman payment
        return redirect()->route('booking.payment', $booking->id);
    }

    public function payment($id)
    {
        $booking = Booking::with('schedule')->findOrFail($id);
        return view('user.payment', compact('booking'));
    }

    public function storePayment(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'payment_method' => 'required',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('payment_proof');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);

        $booking->update([
            'payment_method' => $request->payment_method,
            'payment_proof' => $filename,
            'payment_status' => 'pending'
        ]);

        return redirect('/history');
    }

    public function history()
    {
        $orders = Booking::where('user_id', Auth::id())
            ->with('schedule')
            ->latest()
            ->get();

        return view('user.history', compact('orders'));
    }

    public function detail($id)
    {
        $booking = Booking::with('schedule')->findOrFail($id);
        return view('user.booking_user', compact('booking'));
    }
}