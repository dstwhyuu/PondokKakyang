@props([
    'room',
    'checkIn' => null,
    'checkOut' => null,
    'nights' => null,
])

@php
    $detailParams = array_filter([
        'check_in' => $checkIn,
        'check_out' => $checkOut,
    ]);
    $detailUrl = route('rooms.show', ['room' => $room->slug] + $detailParams);
    $facilities = is_array($room->facilities) ? $room->facilities : [];
@endphp

<article class="group bg-white rounded-3xl border border-sand-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
    <a href="{{ $detailUrl }}" class="relative aspect-[4/3] overflow-hidden bg-sand-100 block">
        <img src="{{ $room->thumbnail_url }}"
             alt="{{ $room->name }}"
             loading="lazy"
             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>

        <div class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur text-forest-950 text-xs font-semibold shadow-sm">
            <svg class="w-3.5 h-3.5 text-forest-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Maks. {{ $room->max_guests }} Tamu
        </div>

        @if ($nights)
            <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-emerald-600/95 text-white text-[11px] font-semibold shadow-sm">
                Tersedia
            </span>
        @elseif (str_contains(strtolower($room->name), 'deluxe'))
            <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-teak-500/95 text-white text-[11px] font-semibold shadow-sm">
                Favorit Tamu
            </span>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-start justify-between gap-2 mb-2">
            <h3 class="font-serif font-bold text-xl text-forest-950 leading-snug">
                <a href="{{ $detailUrl }}" class="hover:text-forest-700 transition">{{ $room->name }}</a>
            </h3>
        </div>

        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed line-clamp-2 mb-4">
            {{ $room->description }}
        </p>

        @if (count($facilities) > 0)
            <div class="flex flex-wrap gap-1.5 mb-5">
                @foreach (array_slice($facilities, 0, 3) as $facility)
                    <span class="px-2.5 py-1 rounded-full bg-sand-100 text-stone-700 text-[11px] font-medium">
                        {{ $facility }}
                    </span>
                @endforeach
                @if (count($facilities) > 3)
                    <span class="px-2.5 py-1 rounded-full bg-forest-100 text-forest-800 text-[11px] font-semibold">
                        +{{ count($facilities) - 3 }} fasilitas
                    </span>
                @endif
            </div>
        @endif

        <div class="mt-auto pt-4 border-t border-sand-100 flex items-center justify-between gap-3">
            <div>
                @if ($nights)
                    <span class="block text-[11px] text-stone-500">Total {{ $nights }} malam</span>
                    <span class="font-bold text-lg text-forest-950">Rp {{ number_format($room->price_per_night * $nights, 0, ',', '.') }}</span>
                @else
                    <span class="block text-[11px] text-stone-500">Harga Direct</span>
                    <span class="font-bold text-lg text-forest-950">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                    <span class="text-xs text-stone-500">/ malam</span>
                @endif
            </div>

            <a href="{{ $detailUrl }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest-900 hover:bg-forest-800 text-white text-xs sm:text-sm font-semibold transition shrink-0">
                {{ $nights ? 'Pesan Sekarang' : 'Lihat Detail' }}
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</article>
