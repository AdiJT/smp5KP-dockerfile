Yth. {{ $reservasi->nama }},

Kami dari SMP Negeri 5 Kota Kupang mengingatkan bahwa peminjaman berikut jatuh tempo pada {{ $reservasi->tanggalJatuhTempo()->translatedFormat('l, j F Y') }}:

Kode   : {{ $reservasi->kode_unik }}
Sarana : {{ $reservasi->namaSarana() }}

Mohon dikembalikan tepat waktu ke Tata Usaha. Abaikan email ini bila sudah dikembalikan.

Terima kasih.
SMP Negeri 5 Kota Kupang
