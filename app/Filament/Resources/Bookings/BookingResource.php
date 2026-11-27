<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Resources\Bookings\Pages\EditBooking;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Models\Booking;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Pesanan & Transaksi';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Daftar Pesanan';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'booking_code';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Reservasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('booking_code')
                            ->label('Kode Booking')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabledOn('edit'),

                        Select::make('room_id')
                            ->label('Kamar / Pondok')
                            ->relationship('room', 'name')
                            ->required(),

                        DatePicker::make('check_in')
                            ->label('Check-in')
                            ->required(),

                        DatePicker::make('check_out')
                            ->label('Check-out')
                            ->after('check_in')
                            ->required(),

                        TextInput::make('total_nights')
                            ->label('Jumlah Malam')
                            ->required()
                            ->numeric()
                            ->minValue(1),

                        TextInput::make('total_price')
                            ->label('Total Tagihan')
                            ->prefix('Rp')
                            ->required()
                            ->numeric(),
                    ]),

                Section::make('Data Tamu & Pembayaran')
                    ->columns(2)
                    ->schema([
                        TextInput::make('guest_name')
                            ->label('Nama Tamu')
                            ->required(),

                        TextInput::make('guest_phone')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->required(),

                        TextInput::make('guest_email')
                            ->label('Email Tamu')
                            ->email()
                            ->required(),

                        Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'pending' => 'Menunggu Pembayaran (Pending)',
                                'paid' => 'Lunas (Paid)',
                                'expired' => 'Kedaluwarsa (Expired)',
                                'cancelled' => 'Dibatalkan (Cancelled)',
                            ])
                            ->default('pending')
                            ->required(),

                        TextInput::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->placeholder('qris / bank_transfer / manual'),

                        DateTimePicker::make('paid_at')
                            ->label('Waktu Lunas'),

                        Textarea::make('special_requests')
                            ->label('Permintaan Khusus')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('booking_code')
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('room.name')
                    ->label('Kamar')
                    ->searchable(),
                TextColumn::make('guest_name')
                    ->label('Nama Tamu')
                    ->searchable(),
                TextColumn::make('guest_phone')
                    ->label('WhatsApp')
                    ->searchable(),
                TextColumn::make('check_in')
                    ->label('Check-in')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('check_out')
                    ->label('Check-out')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('total_price')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'expired' => 'gray',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Lunas',
                        'pending' => 'Pending',
                        'expired' => 'Kedaluwarsa',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst($state),
                    }),
                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Lunas',
                        'expired' => 'Kedaluwarsa',
                        'cancelled' => 'Dibatalkan',
                    ]),
                SelectFilter::make('room_id')
                    ->label('Kamar')
                    ->relationship('room', 'name'),
            ])
            ->recordActions([
                Action::make('markPaid')
                    ->label('Tandai Lunas')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Booking $record): bool => $record->payment_status === 'pending')
                    ->action(function (Booking $record): void {
                        $record->update([
                            'payment_status' => 'paid',
                            'payment_method' => $record->payment_method ?: 'manual_admin',
                            'paid_at' => $record->paid_at ?: now(),
                        ]);
                    }),
                Action::make('invoice')
                    ->label('Invoice')
                    ->url(fn (Booking $record): string => route('bookings.show', $record->booking_code), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
