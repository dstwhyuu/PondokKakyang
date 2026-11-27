@extends('layouts.app')

@section('title', $room->name . ' — ' . config('pondok.name'))

@section('content')
    @php
        $today = \Carbon\Carbon::today()->format('Y-m-d');
        $gallery = $room->images->map(fn ($img) => $img->image_url)->filter()->values();
        if ($gallery->isEmpty()) {
            $gallery = collect([$room->thumbnail_url]);
        }
        $facilities = is_array($room->facilities) ? $room->facilities : [];
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6 sm:pt-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-stone-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-forest-800">Beranda</a>
            <span>/</span>
            <a href="{{ route('home') }}#kamar" class="hover:text-forest-800">Kamar</a>
            <span>/</span>
            <span class="text-forest-950 font-medium truncate">{{ $room->name }}</span>
        </nav>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Left Column: Galeri & Detail Kamar --}}
            <div class="lg:col-span-7 space-y-8">
                {{-- Interactive Image Gallery --}}
                <div class="space-y-3">
                    <div class="relative aspect-[16/10] rounded-3xl overflow-hidden bg-sand-100 border border-sand-200 shadow-sm">
                        <img id="mainRoomImage"
                             src="{{ $gallery->first() ?? 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80' }}"
                             alt="{{ $room->name }}"
                             class="w-full h-full object-cover transition duration-300">
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach ($gallery as $idx => $imgUrl)
                                <button type="button"
                                        data-gallery-src="{{ $imgUrl }}"
                                        class="gallery-thumb aspect-[4/3] rounded-2xl overflow-hidden border-2 {{ $idx === 0 ? 'border-forest-800' : 'border-transparent opacity-75 hover:opacity-100' }} transition cursor-pointer">
                                    <img src="{{ $imgUrl }}" alt="{{ $room->name }} foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Room Header & Description --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-3">
                        <span class="px-3 py-1 rounded-full bg-forest-100 text-forest-900 text-xs font-semibold">
                            Kapasitas Maks. {{ $room->max_guests }} Tamu
                        </span>
                        <span class="px-3 py-1 rounded-full bg-sand-100 text-stone-700 text-xs font-semibold">
                            Check-in 14.00 • Check-out 12.00 WITA
                        </span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-forest-950 mb-4">{{ $room->name }}</h1>
                    <p class="text-stone-600 leading-relaxed text-base">{{ $room->description }}</p>
                </div>

                {{-- Fasilitas --}}
                @if (count($facilities) > 0)
                    <div class="bg-white rounded-3xl p-6 border border-sand-200">
                        <h2 class="font-serif text-xl font-bold text-forest-950 mb-4">Fasilitas Kamar</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($facilities as $facility)
                                <div class="flex items-center gap-2.5 text-sm text-stone-700">
                                    <span class="w-5 h-5 rounded-full bg-forest-100 text-forest-800 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                    <span>{{ $facility }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Informasi Menginap --}}
                <div class="bg-sand-100 rounded-3xl p-6 border border-sand-200">
                    <h2 class="font-serif text-lg font-bold text-forest-950 mb-3">Ketentuan Menginap</h2>
                    <ul class="space-y-2 text-sm text-stone-700">
                        <li>&bull; Harga sudah termasuk pajak dan tidak ada biaya komisi OTA.</li>
                        <li>&bull; Pembayaran dapat dilakukan langsung via QRIS, Virtual Account, atau E-Wallet.</li>
                        <li>&bull; Butuh check-in lebih awal atau info transportasi bandara? Tulis di kolom permintaan khusus.</li>
                    </ul>
                </div>
            </div>

            {{-- Right Column: Sticky Reservation Form --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-sand-200 shadow-lg shadow-stone-900/5">
                    <div class="flex items-baseline justify-between pb-5 border-b border-sand-100 mb-5">
                        <div>
                            <span class="text-2xl sm:text-3xl font-bold text-forest-950">
                                Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                            </span>
                            <span class="text-sm text-stone-500">/ malam</span>
                        </div>
                        <span id="availabilityBadge"
                              class="px-3 py-1 rounded-full text-xs font-semibold {{ $isAvailable ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                            {{ $isAvailable ? 'Tersedia' : 'Tanggal Terisi' }}
                        </span>
                    </div>

                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm" class="space-y-4">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="room_check_in" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-in</label>
                                <input type="date" id="room_check_in" name="check_in"
                                       min="{{ $today }}" value="{{ old('check_in', $checkIn) }}" required
                                       class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-forest-700">
                            </div>
                            <div>
                                <label for="room_check_out" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-out</label>
                                <input type="date" id="room_check_out" name="check_out"
                                       min="{{ $checkIn }}" value="{{ old('check_out', $checkOut) }}" required
                                       class="w-full px-3 py-2.5 rounded-xl border border-sand-200 bg-sand-50 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-forest-700">
                            </div>
                        </div>

                        {{-- Price Breakdown --}}
                        <div class="bg-sand-50 rounded-2xl p-4 border border-sand-200 space-y-2 text-sm">
                            <div class="flex justify-between text-stone-600">
                                <span id="nightsLabel">Rp {{ number_format($room->price_per_night, 0, ',', '.') }} &times; {{ $nights }} malam</span>
                                <span id="subtotalText" class="font-medium text-stone-800">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-stone-600">
                                <span>Biaya Layanan Direct Booking</span>
                                <span class="text-emerald-700 font-semibold">Gratis</span>
                            </div>
                            <div class="pt-2 border-t border-sand-200 flex justify-between items-center font-bold text-base text-forest-950">
                                <span>Total Pembayaran</span>
                                <span id="totalPriceText">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div id="unavailableWarning" class="{{ $isAvailable ? 'hidden' : '' }} rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">
                            Kamar tidak tersedia pada tanggal yang dipilih (sudah dipesan atau diblokir admin). Silakan pilih tanggal lain.
                        </div>

                        <div class="pt-2 space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Data Tamu (Tanpa Login)</h3>

                            <div>
                                <label for="guest_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Lengkap *</label>
                                <input type="text" id="guest_name" name="guest_name" value="{{ old('guest_name') }}" required
                                       placeholder="Contoh: Made Wijaya"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">
                            </div>

                            <div>
                                <label for="guest_phone" class="block text-xs font-medium text-stone-700 mb-1">Nomor WhatsApp *</label>
                                <input type="tel" id="guest_phone" name="guest_phone" value="{{ old('guest_phone') }}" required
                                       placeholder="0812xxxxxxxx"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">
                            </div>

                            <div>
                                <label for="guest_email" class="block text-xs font-medium text-stone-700 mb-1">Email (untuk bukti booking) *</label>
                                <input type="email" id="guest_email" name="guest_email" value="{{ old('guest_email') }}" required
                                       placeholder="nama@email.com"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-sand-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">
                            </div>

                            <div>
                                <label for="special_requests" class="block text-xs font-medium text-stone-700 mb-1">Permintaan Khusus (Opsional)</label>
                                <textarea id="special_requests" name="special_requests" rows="2"
                                          placeholder="Contoh: Check-in jam 16.00 WITA, minta ekstra selimut"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-sand-200 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">{{ old('special_requests') }}</textarea>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div id="formErrorBox" class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <button type="submit" id="submitBookingBtn" @disabled(! $isAvailable)
                                class="w-full py-3.5 px-5 rounded-xl bg-forest-900 hover:bg-forest-800 disabled:bg-stone-300 disabled:cursor-not-allowed text-white font-semibold text-sm transition shadow-sm cursor-pointer">
                            Bayar Sekarang (Midtrans)
                        </button>
                        <p class="text-[11px] text-center text-stone-500">
                            Pembayaran aman via Midtrans (QRIS, Virtual Account, GoPay/ShopeePay).
                        </p>
                    </form>
                </div>
            </aside>
        </div>

        {{-- Pondok Lainnya --}}
        @if ($otherRooms->isNotEmpty())
            <section class="mt-16 pt-12 border-t border-sand-200">
                <h2 class="font-serif text-2xl font-bold text-forest-950 mb-6">Pilihan Pondok Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($otherRooms as $other)
                        <x-room-card :room="$other" :check-in="$checkIn" :check-out="$checkOut" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        // Gallery thumbnail switcher
        const mainImg = document.getElementById('mainRoomImage');
        const thumbs = document.querySelectorAll('.gallery-thumb');
        thumbs.forEach(btn => {
            btn.addEventListener('click', () => {
                if (mainImg && btn.dataset.gallerySrc) {
                    mainImg.src = btn.dataset.gallerySrc;
                }
                thumbs.forEach(t => {
                    t.classList.remove('border-forest-800');
                    t.classList.add('border-transparent', 'opacity-75');
                });
                btn.classList.add('border-forest-800');
                btn.classList.remove('border-transparent', 'opacity-75');
            });
        });

        // Live date check & price update
        const checkIn = document.getElementById('room_check_in');
        const checkOut = document.getElementById('room_check_out');
        const nightsLabel = document.getElementById('nightsLabel');
        const subtotalText = document.getElementById('subtotalText');
        const totalPriceText = document.getElementById('totalPriceText');
        const badge = document.getElementById('availabilityBadge');
        const warning = document.getElementById('unavailableWarning');
        const submitBtn = document.getElementById('submitBookingBtn');
        const pricePerNight = {{ (int) $room->price_per_night }};
        const checkUrl = "{{ route('rooms.check-dates', $room->slug) }}";

        const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);

        async function refreshAvailability() {
            if (!checkIn.value || !checkOut.value || checkOut.value <= checkIn.value) return;

            try {
                const params = new URLSearchParams({ check_in: checkIn.value, check_out: checkOut.value });
                const res = await fetch(`${checkUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();

                nightsLabel.textContent = `${formatRupiah(pricePerNight)} × ${data.nights} malam`;
                subtotalText.textContent = formatRupiah(data.total_price);
                totalPriceText.textContent = formatRupiah(data.total_price);

                if (data.available) {
                    badge.textContent = 'Tersedia';
                    badge.className = 'px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800';
                    warning.classList.add('hidden');
                    submitBtn.disabled = false;
                } else {
                    badge.textContent = 'Tanggal Terisi';
                    badge.className = 'px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700';
                    warning.classList.remove('hidden');
                    submitBtn.disabled = true;
                }
            } catch (err) {
                console.error(err);
            }
        }

        checkIn?.addEventListener('change', () => {
            if (!checkIn.value) return;
            const nextDay = new Date(checkIn.value);
            nextDay.setDate(nextDay.getDate() + 1);
            const minOut = nextDay.toISOString().split('T')[0];
            checkOut.min = minOut;
            if (!checkOut.value || checkOut.value <= checkIn.value) {
                checkOut.value = minOut;
            }
            refreshAvailability();
        });

        checkOut?.addEventListener('change', refreshAvailability);

        // Scroll to form if there are validation errors, and show loading feedback on submit
        const bookingForm = document.getElementById('bookingForm');
        const formErrorBox = document.getElementById('formErrorBox');
        if (formErrorBox) {
            bookingForm?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        bookingForm?.addEventListener('submit', function () {
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses Pesanan...';
            }
        });
    })();
</script>
@endpush
