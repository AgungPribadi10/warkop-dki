<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationConfirmationMail;

class ReservationService
{
    /**
     * Cek apakah meja tersedia pada slot yang diminta.
     * Mengecualikan reservasi yang sudah dibatalkan.
     */
    public function checkAvailability(int $tableId, string $date, string $time): bool
    {
        return !Reservation::where('table_id', $tableId)
            ->where('date', $date)
            ->where('time', $time)
            ->whereNotIn('status', [Reservation::STATUS_CANCELLED])
            ->exists();
    }

    /**
     * Ambil semua meja yang tersedia pada tanggal & time slot tertentu.
     */
    public function getAvailableTables(string $date, string $time)
    {
        return Table::availableAt($date, $time)->get();
    }

    /**
     * Buat reservasi baru dengan menggunakan DB lock untuk mencegah race condition.
     *
     * @throws \Exception jika meja sudah terpakai
     */
    public function createReservation(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            // Kunci baris meja agar tidak ada 2 request bersamaan
            $table = Table::where('id', $data['table_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Double-check availability di dalam transaction
            $alreadyBooked = Reservation::where('table_id', $table->id)
                ->where('date', $data['date'])
                ->where('time', $data['time'])
                ->whereNotIn('status', [Reservation::STATUS_CANCELLED])
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                throw new \Exception('Maaf, meja ini sudah dipesan untuk waktu tersebut. Silakan pilih meja atau waktu lain.');
            }

            $reservation = Reservation::create([
                'table_id'     => $data['table_id'],
                'name'         => $data['name'],
                'phone'        => $data['phone'],
                'email'        => $data['email'],
                'date'         => $data['date'],
                'time'         => $data['time'],
                'people_count' => $data['people_count'],
                'notes'        => $data['notes'] ?? null,
                'status'       => Reservation::STATUS_PENDING,
            ]);

            // Kirim Email Konfirmasi
            try {
                Mail::to($reservation->email)->send(new ReservationConfirmationMail($reservation));
            } catch (\Exception $e) {
                // Log error tapi jangan gagalkan reservasi
                \Log::error('Gagal mengirim email reservasi: ' . $e->getMessage());
            }

            return $reservation;
        });
    }
}
