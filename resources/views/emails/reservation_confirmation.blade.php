<x-mail::message>
# Konfirmasi Reservasi

Halo **{{ $reservation->name }}**,

Terima kasih telah melakukan reservasi di **Warkop DKI 93**. Pesanan meja Anda telah kami terima dengan detail sebagai berikut:

<x-mail::panel>
**Detail Reservasi:**
- **Kode:** {{ $reservation->reservation_code }}
- **Meja:** Meja {{ $reservation->meja->number }} ({{ $reservation->meja->location_label }})
- **Tanggal:** {{ $reservation->date->format('d/m/Y') }}
- **Waktu:** {{ $reservation->time }} - {{ $reservation->end_time }} WIB
- **Jumlah Orang:** {{ $reservation->people_count }} Orang
</x-mail::panel>

Mohon tiba tepat waktu. Reservasi dapat dibatalkan otomatis jika tidak hadir dalam 15 menit dari jam booking.

Jika Anda ingin memesan menu terlebih dahulu atau melakukan konfirmasi cepat, silakan klik tombol di bawah ini:

<x-mail::button :url="$reservation->whatsapp_link">
Konfirmasi via WhatsApp
</x-mail::button>

Sampai jumpa di Warkop DKI 93!

Salam hangat,<br>
**{{ config('app.name') }}**
</x-mail::message>
