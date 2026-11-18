@php($warna = ['menunggu' => 'badge-warning', 'disetujui' => 'badge-success', 'diterima' => 'badge-success', 'dikonfirmasi' => 'badge-success', 'revisi' => 'badge-info', 'ditolak' => 'badge-danger'][$status] ?? 'badge-neutral')
<span class="badge {{ $warna }}">{{ ucfirst($status) }}</span>
