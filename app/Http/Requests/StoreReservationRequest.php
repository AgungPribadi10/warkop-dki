<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:100'],
            'phone'        => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,12}$/'],
            'email'        => ['required', 'email', 'max:150'],
            'date'         => ['required', 'date', 'after_or_equal:today'],
            'time'         => ['required', 'string', 'in:' . implode(',', config('warkop.reservation_time_slots'))],
            'people_count' => ['required', 'integer', 'min:1', 'max:50'],
            'table_id'     => ['required', 'integer', 'exists:tables,id'],
            'notes'        => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Nama wajib diisi.',
            'phone.required'        => 'Nomor HP wajib diisi.',
            'phone.regex'           => 'Format nomor HP tidak valid. Gunakan format: 08xxx atau +628xxx',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'date.required'         => 'Tanggal reservasi wajib diisi.',
            'date.after_or_equal'   => 'Tanggal reservasi tidak boleh di masa lalu.',
            'time.required'         => 'Jam reservasi wajib dipilih.',
            'time.in'               => 'Jam reservasi tidak valid.',
            'people_count.required' => 'Jumlah orang wajib diisi.',
            'people_count.min'      => 'Jumlah orang minimal 1.',
            'table_id.required'     => 'Meja wajib dipilih.',
            'table_id.exists'       => 'Meja tidak ditemukan.',
        ];
    }

    /**
     * Validasi tambahan: cek kapasitas meja dan double booking
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $tableId = $this->input('table_id');
            $date    = $this->input('date');
            $time    = $this->input('time');

            if (!$tableId || !$date || !$time) {
                return;
            }

            // Cek kapasitas meja
            $table = \App\Models\Table::where('id', $tableId)->where('is_active', true)->first();
            if ($table && $this->input('people_count') > $table->capacity) {
                $validator->errors()->add('people_count',
                    "Jumlah orang ({$this->input('people_count')}) melebihi kapasitas meja {$table->number} ({$table->capacity} orang)."
                );
                return;
            }

            // Cek double booking
            $isBooked = Reservation::where('table_id', $tableId)
                ->where('date', $date)
                ->where('time', $time)
                ->whereNotIn('status', [Reservation::STATUS_CANCELLED])
                ->exists();

            if ($isBooked) {
                $validator->errors()->add('table_id',
                    'Maaf, meja ini sudah dipesan untuk waktu tersebut. Silakan pilih meja atau waktu lain.'
                );
            }
        });
    }
}
