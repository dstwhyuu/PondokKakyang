<?php

namespace App\Filament\Widgets;

use App\Models\BlockedDate;
use App\Models\Booking;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BookingStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('payment_status', 'pending')->count();

        $paidThisMonthQuery = Booking::where('payment_status', 'paid')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);

        $paidThisMonthCount = (clone $paidThisMonthQuery)->count();
        $revenueThisMonth = (int) (clone $paidThisMonthQuery)->sum('total_price');

        $activeBlockedCount = BlockedDate::whereDate('end_date', '>=', Carbon::today())->count();

        return [
            Stat::make('Total Pesanan Masuk', (string) $totalBookings)
                ->description("{$pendingBookings} menunggu pembayaran")
                ->color('info'),

            Stat::make('Pesanan Lunas Bulan Ini', (string) $paidThisMonthCount)
                ->description('Terverifikasi lunas')
                ->color('success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($revenueThisMonth, 0, ',', '.'))
                ->description('Dari transaksi direct booking lunas')
                ->color('success'),

            Stat::make('Blokir Tanggal Aktif', (string) $activeBlockedCount)
                ->description('Agoda / WA / Maintenance')
                ->color('warning'),
        ];
    }
}
