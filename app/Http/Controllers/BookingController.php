<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class BookingController extends Controller
{
    public function proses(Request $request)
    {
        $request->validate([
            'nama_pria' => 'required|string|max:255',
            'nama_wanita' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
            'jumlah_tamu' => 'required|integer',
            'lokasi_acara' => 'required|string|max:255',
            'paket_pilihan' => 'required|string',
            'vendor_tambahan' => 'nullable|string',
            'metode_pembayaran' => 'required|string',
            'total_harga' => 'required|numeric',
        ]);

        try {
            $tanggalFormatted = Carbon::parse($request->tanggal_acara)->format('Y-m-d');

            $invoiceRandom = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

            $booking = Booking::create([
                'USER_ID'           => 1,
                'INVOICE_NUMBER'    => $invoiceRandom,
                'NAMA_PRIA'         => $request->nama_pria,
                'NAMA_WANITA'       => $request->nama_wanita,
                'TANGGAL_ACARA'     => $tanggalFormatted,
                'JUMLAH_TAMU'       => $request->jumlah_tamu,
                'LOKASI_ACARA'      => $request->lokasi_acara,
                'PACKAGE_NAME'      => $request->paket_pilihan,
                // 'VENDOR_TAMBAHAN'   => $request->vendor_tambahan ?? '-',
                'TOTAL_HARGA'       => $request->total_harga,
                'PAYMENT_MODE'      => $request->metode_pembayaran,
                'STATUS_PEMBAYARAN' => 'Pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil disimpan!',
                'data' => $booking
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error Database Oracle: ' . $e->getMessage()
            ], 400);
        }
    }
    public function uploadBukti(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $booking = Booking::where('INVOICE_NUMBER', $request->invoice_number)->first();

            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Data pesanan tidak ditemukan.'], 404);
            }

            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');

                $fileName = 'bukti-' . $request->invoice_number . '.' . $file->getClientOriginalExtension();

                $file->move(public_path('uploads/bukti_transfer'), $fileName);

                $booking->update([
                    'BUKTI_TRANSFER' => $fileName,
                    'STATUS_PEMBAYARAN' => 'Paid'
                ]);

                session()->forget(['paket', 'vendor', 'total_harga']);

                return response()->json([
                    'success' => true,
                    'message' => 'Bukti transfer berhasil diunggah!',
                    'file_name' => $fileName
                ]);
            }

            return response()->json(['success' => false, 'message' => 'File tidak ditemukan.'], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan ke database: ' . $e->getMessage()
            ], 500);
        }
    }

    public function riwayat()
    {
        $riwayatBooking = Booking::orderBy('ID', 'desc')->get();
        return view('public.riwayat_booking', compact('riwayatBooking'));
    }

    public function batal($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->delete();

            return redirect()->route('booking.riwayat')->with('success', 'Pesanan pernikahan berhasil dibatalkan dan dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('booking.riwayat')->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
}
