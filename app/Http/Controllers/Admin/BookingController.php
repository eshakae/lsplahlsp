<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    // Melihat daftar semua pesanan dari semua user
    public function index()
    {
        // Mengambil data booking beserta relasi user dan schedule
        $bookings = Booking::with(['user', 'schedule'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

     public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'approved';
        $booking->payment_status = 'approved';
        $booking->save();

        return back();
    }

    public function reject($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'rejected';
        $booking->payment_status = 'rejected';
        $booking->save();

        return back();
    }
}