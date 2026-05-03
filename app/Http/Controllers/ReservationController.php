<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Table;
use App\Services\CartService;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService,
        private CartService $cartService
    ) {}

    public function create()
    {
        $timeSlots  = config('warkop.reservation_time_slots');
        $tables     = Table::active()->get();
        $cartCount  = $this->cartService->getCount();

        return view('reservation.create', compact('timeSlots', 'tables', 'cartCount'));
    }

    public function store(StoreReservationRequest $request)
    {
        try {
            $reservation = $this->reservationService->createReservation($request->validated());

            if ($this->cartService->getCount() > 0) {
                // Simpan reservation_id ke session agar otomatis terhubung ke pesanan jika lanjut ke pembayaran
                session(['reservation_id' => $reservation->id]);

                return redirect()->route('checkout')
                    ->with('success', 'Reservasi berhasil dibuat! Silakan lanjutkan ke pembayaran.');
            } else {
                return redirect()->route('reservation.success', $reservation->reservation_code)
                    ->with('success', 'Reservasi berhasil dibuat!');
            }

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['table_id' => $e->getMessage()]);
        }
    }

    /**
     * AJAX: cek ketersediaan meja untuk tanggal & waktu tertentu
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'date'     => ['required', 'date', 'after_or_equal:today'],
            'time'     => ['required', 'string'],
            'table_id' => ['required', 'integer', 'exists:tables,id'],
        ]);

        $available = $this->reservationService->checkAvailability(
            (int) $request->table_id,
            $request->date,
            $request->time
        );

        return response()->json(['available' => $available]);
    }

    /**
     * AJAX: ambil meja tersedia untuk tanggal & waktu tertentu
     */
    public function availableTables(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string'],
        ]);

        $tables = $this->reservationService->getAvailableTables(
            $request->date,
            $request->time
        );

        return response()->json(['tables' => $tables]);
    }

    public function success(string $code)
    {
        $reservation = \App\Models\Reservation::where('reservation_code', $code)
            ->with('meja')
            ->firstOrFail();

        $cartCount = $this->cartService->getCount();

        return view('reservation.success', compact('reservation', 'cartCount'));
    }
}
