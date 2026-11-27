@extends('layouts.app')

@section('title', 'Booking ' . $booking->booking_code . ' — ' . config('pondok.name'))

@section('content')
    @php
        $isPending = $booking->payment_status === 'pending';
        $isPaid = $booking->payment_status === 'paid';
        $isExpired = $booking->payment_status === 'expired';
        $isCancelled = $booking->payment_status === 'cancelled';

        $statusConfig = match ($booking->payment_status) {
            'paid' => ['label' => 'Lunas', 'bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'icon' => '✓'],
            'pending' => ['label' => 'Menunggu Pembayaran', 'bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'icon' => '⏳'],
            'expired' => ['label' => 'Kedaluwarsa', 'bg' => 'bg-stone-100', 'text' => 'text-stone-600', 'icon' => '✕'],
            'cancelled' => ['label' => 'Dibatalkan', 'bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => '✕'],
            default => ['label' => ucfirst($booking->payment_status), 'bg' => 'bg-stone-100', 'text' => 'text-stone-600', 'icon' => '?'],
        };

        $waMessage = "Halo Admin Pondok Kakyang Bedugul 🏡\n\n"
            . "Saya *{$booking->guest_name}* ingin mengkonfirmasi booking:\n\n"
            . "🔖 Kode Booking: *{$booking->booking_code}*\n"
            . "🏠 Kamar: *{$room->name}*\n"
            . "📅 Check-in: *{$booking->check_in->translatedFormat('d M Y')}*\n"
            . "📅 Check-out: *{$booking->check_out->translatedFormat('d M Y')}*\n"
            . "🌙 Durasi: *{$booking->total_nights} malam*\n"
            . "💰 Total: *Rp " . number_format($booking->total_price, 0, ',', '.') . "*\n"
            . "✅ Status: *" . $statusConfig['label'] . "*\n\n"
            . "Mohon konfirmasi reservasi saya. Terima kasih! 🙏";
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

        {{-- Success Banner for Paid --}}
        @if ($isPaid)
            <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-6 sm:p-8 text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-emerald-900 mb-2">Pembayaran Berhasil!</h1>
                <p class="text-emerald-800 text-sm sm:text-base">
                    Reservasi Anda di <strong>{{ $room->name }}</strong> telah dikonfirmasi. Simpan halaman ini sebagai bukti booking.
                </p>
            </div>
        @endif

        @if ($isPending)
            <div class="bg-amber-50 border border-amber-200 rounded-3xl p-6 sm:p-8 text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-amber-900 mb-2">Menunggu Pembayaran</h1>
                <p class="text-amber-800 text-sm sm:text-base mb-5">
                    Klik tombol di bawah untuk melanjutkan ke pembayaran via QRIS, Virtual Account, atau E-Wallet.
                </p>

                @if ($booking->snap_token)
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" id="payNowBtn"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-forest-900 hover:bg-forest-800 text-white font-semibold text-sm transition shadow-md cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span id="payNowBtnText">Bayar Sekarang</span>
                        </button>
                        <button type="button" id="checkStatusBtn"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl border border-amber-300 bg-white hover:bg-amber-100/60 text-amber-900 font-semibold text-sm transition cursor-pointer">
                            Cek Status Pembayaran
                        </button>
                    </div>
                @else
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700 mt-4">
                        <strong>Snap Token belum tersedia.</strong> Pastikan Server Key & Client Key Midtrans Sandbox sudah diisi di file <code>.env</code> dan coba buat booking baru.
                    </div>
                @endif
            </div>
        @endif

        @if ($isExpired || $isCancelled)
            <div class="bg-stone-50 border border-stone-200 rounded-3xl p-6 sm:p-8 text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-stone-200 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-stone-700 mb-2">
                    Booking {{ $isExpired ? 'Kedaluwarsa' : 'Dibatalkan' }}
                </h1>
                <p class="text-stone-600 text-sm sm:text-base mb-5">
                    {{ $isExpired ? 'Waktu pembayaran telah habis.' : 'Transaksi ini telah dibatalkan.' }}
                    Silakan buat reservasi baru jika masih berminat.
                </p>
                <a href="{{ route('rooms.show', $room->slug) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-forest-900 hover:bg-forest-800 text-white font-semibold text-sm transition">
                    Pesan Ulang Kamar Ini
                </a>
            </div>
        @endif

        {{-- Invoice Card --}}
        <div class="bg-white rounded-3xl border border-sand-200 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="bg-forest-950 text-white p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="w-8 h-8 rounded-lg bg-teak-500 text-white flex items-center justify-center font-serif font-bold text-sm">PK</span>
                            <span class="font-serif font-bold text-lg">{{ config('pondok.name') }}</span>
                        </div>
                        <p class="text-sand-200/80 text-xs">{{ config('pondok.address') }}</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="block text-xs text-sand-200/70 uppercase tracking-wider">Kode Booking</span>
                        <span class="font-mono font-bold text-lg sm:text-xl tracking-wide">{{ $booking->booking_code }}</span>
                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 sm:p-8 space-y-6">
                {{-- Status Badge --}}
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-stone-500">Status Pembayaran</span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} text-xs sm:text-sm font-bold whitespace-nowrap">
                        {{ $statusConfig['icon'] }} {{ $statusConfig['label'] }}
                    </span>
                </div>

                {{-- Room Info --}}
                <div class="flex items-start gap-4 bg-sand-50 rounded-2xl p-4 border border-sand-200">
                    <img src="{{ $room->thumbnail_url }}"
                         alt="{{ $room->name }}"
                         class="w-20 h-20 rounded-xl object-cover shrink-0 hidden sm:block">
                    <div>
                        <h3 class="font-serif font-bold text-lg text-forest-950">{{ $room->name }}</h3>
                        <p class="text-sm text-stone-600 mt-1">
                            {{ $booking->check_in->translatedFormat('d M Y') }} &rarr; {{ $booking->check_out->translatedFormat('d M Y') }}
                            &bull; {{ $booking->total_nights }} malam
                        </p>
                    </div>
                </div>

                {{-- Guest Details --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div>
                        <span class="text-xs font-semibold uppercase text-stone-500">Nama Tamu</span>
                        <p class="font-medium text-forest-950">{{ $booking->guest_name }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase text-stone-500">Nomor WhatsApp</span>
                        <p class="font-medium text-forest-950">{{ $booking->guest_phone }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase text-stone-500">Email</span>
                        <p class="font-medium text-forest-950">{{ $booking->guest_email }}</p>
                    </div>
                    @if ($booking->special_requests)
                        <div>
                            <span class="text-xs font-semibold uppercase text-stone-500">Permintaan Khusus</span>
                            <p class="font-medium text-forest-950">{{ $booking->special_requests }}</p>
                        </div>
                    @endif
                </div>

                {{-- Price Breakdown --}}
                <div class="border-t border-sand-200 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>{{ $room->name }} &times; {{ $booking->total_nights }} malam</span>
                        <span>Rp {{ number_format($room->price_per_night * $booking->total_nights, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Biaya Layanan Direct Booking</span>
                        <span class="text-emerald-700 font-semibold">Gratis</span>
                    </div>
                    <div class="pt-3 border-t border-sand-200 flex justify-between font-bold text-lg text-forest-950">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($isPaid && $booking->payment_method)
                    <div class="flex items-center gap-2 text-sm text-stone-600">
                        <span class="text-xs font-semibold uppercase text-stone-500">Metode:</span>
                        <span class="font-medium">{{ strtoupper(str_replace('_', ' ', $booking->payment_method)) }}</span>
                        @if ($booking->paid_at)
                            <span>&bull;</span>
                            <span>{{ $booking->paid_at->translatedFormat('d M Y, H:i') }} WITA</span>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Action Buttons --}}
            <div class="border-t border-sand-200 p-6 sm:p-8 flex flex-col sm:flex-row gap-3">
                @if ($isPaid)
                    <a href="https://wa.me/{{ config('pondok.whatsapp_number') }}?text={{ urlencode($waMessage) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.34.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.89 11.89 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.93 0-3.18-1.24-6.17-3.47-8.41Z"/>
                        </svg>
                        Konfirmasi ke WhatsApp Admin
                    </a>
                @endif

                <button type="button" onclick="window.print()"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-sand-200 bg-white hover:bg-sand-50 text-stone-700 font-semibold text-sm transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Bukti Booking
                </button>

                <a href="{{ route('home') }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-sand-200 bg-white hover:bg-sand-50 text-stone-700 font-semibold text-sm transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection

@if ($isPending && $booking->snap_token)
    @push('head')
        @php
            $snapUrl = $isProduction
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js';
        @endphp
        <script src="{{ $snapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endpush

    @push('scripts')
        <script>
            (function () {
                const payBtn = document.getElementById('payNowBtn');
                const payBtnText = document.getElementById('payNowBtnText');
                const checkBtn = document.getElementById('checkStatusBtn');
                const syncUrl = "{{ route('bookings.sync', $booking->booking_code) }}";
                const csrfToken = "{{ csrf_token() }}";

                async function syncAndReload(label) {
                    if (payBtnText) payBtnText.textContent = label || 'Memverifikasi Pembayaran...';
                    if (payBtn) payBtn.disabled = true;
                    if (checkBtn) checkBtn.disabled = true;

                    try {
                        await fetch(syncUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                        });
                    } catch (e) {
                        console.error('Status sync failed:', e);
                    } finally {
                        window.location.reload();
                    }
                }

                payBtn?.addEventListener('click', function () {
                    if (typeof window.snap === 'undefined') {
                        alert('Layanan Midtrans Snap gagal dimuat. Pastikan koneksi internet aktif dan Client Key Sandbox sudah benar, lalu refresh halaman.');
                        return;
                    }

                    window.snap.pay('{{ $booking->snap_token }}', {
                        onSuccess: function () {
                            syncAndReload('Pembayaran Sukses, Memperbarui...');
                        },
                        onPending: function () {
                            syncAndReload('Memperbarui Status...');
                        },
                        onError: function (result) {
                            console.error('Payment error:', result);
                            alert('Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
                        },
                        onClose: function () {
                            syncAndReload('Memeriksa Status...');
                        }
                    });
                });

                checkBtn?.addEventListener('click', function () {
                    checkBtn.textContent = 'Mengecek...';
                    syncAndReload('Mengecek Status...');
                });
            })();
        </script>
    @endpush
@endif
