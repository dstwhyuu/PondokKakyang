@extends('layouts.app')

@section('title', 'Hasil Ketersediaan Kamar — ' . config('pondok.name'))

@section('content')
    @php
        $today = \Carbon\Carbon::today()->format('Y-m-d');
    @endphp

    <section class="bg-forest-950 text-white py-10 sm:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-sand-200 hover:text-white mb-4">
                &larr; Kembali ke Beranda
            </a>
            <h1 class="font-serif text-2xl sm:text-4xl font-bold mb-2">Ketersediaan Pondok</h1>
            <p class="text-sm sm:text-base text-sand-100/85">
                Menampilkan unit yang tersedia untuk
                <strong class="text-white">{{ \Carbon\Carbon::parse($checkIn)->translatedFormat('d M Y') }}</strong>
                &ndash;
                <strong class="text-white">{{ \Carbon\Carbon::parse($checkOut)->translatedFormat('d M Y') }}</strong>
                ({{ $nights }} malam, {{ $guests }} tamu).
            </p>

            {{-- Form Ubah Pencarian --}}
            <form action="{{ route('availability') }}" method="GET"
                  class="mt-6 bg-white text-stone-800 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end shadow-lg">
                <div>
                    <label for="avail_check_in" class="block text-xs font-semibold uppercase text-stone-500 mb-1">Check-in</label>
                    <input type="date" id="avail_check_in" name="check_in" min="{{ $today }}" value="{{ $checkIn }}" required
                           class="w-full px-3 py-2 rounded-xl border border-sand-200 bg-sand-50 text-sm font-medium">
                </div>
                <div>
                    <label for="avail_check_out" class="block text-xs font-semibold uppercase text-stone-500 mb-1">Check-out</label>
                    <input type="date" id="avail_check_out" name="check_out" min="{{ $checkIn }}" value="{{ $checkOut }}" required
                           class="w-full px-3 py-2 rounded-xl border border-sand-200 bg-sand-50 text-sm font-medium">
                </div>
                <div>
                    <label for="avail_guests" class="block text-xs font-semibold uppercase text-stone-500 mb-1">Tamu</label>
                    <select id="avail_guests" name="guests" class="w-full px-3 py-2 rounded-xl border border-sand-200 bg-sand-50 text-sm font-medium">
                        @foreach ([1, 2, 3, 4] as $g)
                            <option value="{{ $g }}" @selected($guests === $g)>{{ $g }} Tamu</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-forest-900 hover:bg-forest-800 text-white text-sm font-semibold transition cursor-pointer">
                    Perbarui Pencarian
                </button>
            </form>

            @if ($errors->any())
                <div class="mt-4 bg-red-500/20 border border-red-300/40 text-red-100 rounded-xl px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12">
        @if ($rooms->isEmpty())
            <div class="bg-white rounded-3xl border border-sand-200 p-8 sm:p-12 text-center max-w-2xl mx-auto">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="font-serif text-2xl font-bold text-forest-950 mb-2">Belum Ada Kamar yang Cocok</h2>
                <p class="text-sm text-stone-600 mb-6">
                    Semua kamar dengan kapasitas minimal {{ $guests }} tamu pada tanggal tersebut sudah terisi atau diblokir. Silakan coba tanggal lain atau hubungi admin kami via WhatsApp untuk opsi unit tambahan.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}#cek-tanggal" class="px-5 py-2.5 rounded-xl border border-sand-200 text-sm font-semibold text-stone-700 hover:bg-sand-100">
                        Ubah Tanggal
                    </a>
                    <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode("Halo Admin Pondok Kakyang, saya mencari kamar untuk {$guests} tamu tanggal {$checkIn} s/d {$checkOut}.") }}"
                       target="_blank" rel="noopener noreferrer"
                       class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Tanya Admin via WhatsApp
                    </a>
                </div>
            </div>
        @else
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-stone-600">
                    Ditemukan <strong class="text-forest-950">{{ $rooms->count() }}</strong> dari {{ $allRoomsCount }} tipe kamar tersedia.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($rooms as $room)
                    <x-room-card :room="$room" :check-in="$checkIn" :check-out="$checkOut" :nights="$nights" />
                @endforeach
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const checkIn = document.getElementById('avail_check_in');
        const checkOut = document.getElementById('avail_check_out');
        if (!checkIn || !checkOut) return;

        checkIn.addEventListener('change', function () {
            if (!checkIn.value) return;
            const nextDay = new Date(checkIn.value);
            nextDay.setDate(nextDay.getDate() + 1);
            const minOut = nextDay.toISOString().split('T')[0];
            checkOut.min = minOut;
            if (!checkOut.value || checkOut.value <= checkIn.value) {
                checkOut.value = minOut;
            }
        });
    })();
</script>
@endpush
