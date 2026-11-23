@extends('layouts.admin')

@php($akun = auth()->user())
@section('title', 'Dashboard')
@section('judul', 'Dashboard')
@section('subjudul', now()->translatedFormat('l, j F Y'))

@section('content')
        @if ($akun->punyaPeran('reservasi'))
          @include('partials.jatuh-tempo')
        @endif

        <section class="card">
          <div class="eyebrow">Selamat datang, {{ $akun->name }}</div>
          <h2 class="mt-8" style="font-size:22px">{{ $akun->namaPeran() }}</h2>
          <p class="small muted mt-8">
            @if ($akun->adalahOperator())
              Sebagai operator, Anda dapat membuka semua menu, termasuk Kelola Akun.
            @else
              Menu di bawah ini sesuai role Anda. Hubungi operator jika membutuhkan akses ke menu lain.
            @endif
          </p>
        </section>
        @isset($grafik)
          @include('admin.partials.grafik-layanan')
        @endisset

        @forelse (\App\Support\MenuAdmin::untuk($akun) as $grup => $daftar)
          <h3 class="mt-32">{{ $grup }}</h3>
          <div class="grid grid-4 mt-16">
            @foreach ($daftar as [$label, $route])
              <a class="card link-card" href="{{ route($route) }}"><h3>{{ $label }}</h3><span class="card-link">Buka &rarr;</span></a>
            @endforeach
          </div>
        @empty
          <div class="note-box note-warning">Akun Anda belum memiliki role. Hubungi operator sekolah.</div>
        @endforelse
@endsection
