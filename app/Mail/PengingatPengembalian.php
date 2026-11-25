<?php

namespace App\Mail;

use App\Models\ReservasiSarana;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Email pengingat H-3 pengembalian sarana/barang, dikirim dari email sekolah ke email peminjam. */
class PengingatPengembalian extends Mailable
{
    public function __construct(public ReservasiSarana $reservasi) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pengingat pengembalian '.$this->reservasi->kode_unik.' - SMP Negeri 5 Kota Kupang');
    }

    public function content(): Content
    {
        return new Content(text: 'email.pengingat-pengembalian');
    }
}
