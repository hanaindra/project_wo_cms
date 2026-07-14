<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index()
    {
        $allBookings = Booking::orderBy('ID', 'desc')->get();

        return view('admin.dashboard', compact('allBookings'));
    }

    public function konfirmasi($id)
    {
        try {
            $booking = Booking::findOrFail($id);

            $booking->STATUS_PEMBAYARAN = 'Confirmed';
            $booking->save();

            return redirect()->route('admin.dashboard')->with('success', 'Pembayaran booking berhasil diverifikasi!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal memverifikasi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Data booking berhasil dihapus dari Oracle.');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
