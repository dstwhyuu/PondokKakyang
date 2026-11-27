<?php

namespace App\Filament\Resources\BlockedDates;

use App\Filament\Resources\BlockedDates\Pages\CreateBlockedDate;
use App\Filament\Resources\BlockedDates\Pages\EditBlockedDate;
use App\Filament\Resources\BlockedDates\Pages\ListBlockedDates;
use App\Models\BlockedDate;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BlockedDateResource extends Resource
{
    protected static ?string $model = BlockedDate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNoSymbol;

    protected static ?string $navigationLabel = 'Blokir Tanggal';

    protected static ?string $modelLabel = 'Blokir Tanggal';

    protected static ?string $pluralModelLabel = 'Blokir Tanggal (Anti-Double Booking)';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tandai Tanggal Terisi / Ditutup')
                    ->description('Gunakan menu ini saat ada pesanan masuk dari Agoda, WhatsApp, atau perawatan kamar agar tanggal otomatis tertutup di website.')
                    ->columns(2)
                    ->schema([
                        Select::make('room_id')
                            ->label('Kamar / Pondok')
                            ->relationship('room', 'name')
                            ->required(),

                        Select::make('source')
                            ->label('Sumber Blokir')
                            ->options([
                                'agoda' => 'Agoda',
                                'whatsapp' => 'WhatsApp',
                                'maintenance' => 'Perawatan (Maintenance)',
                                'manual' => 'Blokir Manual',
                            ])
                            ->default('agoda')
                            ->required(),

                        DatePicker::make('start_date')
                            ->label('Tanggal Check-in / Mulai')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Check-out / Selesai')
                            ->after('start_date')
                            ->required(),

                        TextInput::make('notes')
                            ->label('Catatan')
                            ->placeholder('Contoh: Reservasi Agoda a.n. Made Putra')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'desc')
            ->columns([
                TextColumn::make('room.name')
                    ->label('Kamar')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('source')
                    ->label('Sumber')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'agoda' => 'info',
                        'whatsapp' => 'success',
                        'maintenance' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'agoda' => 'Agoda',
                        'whatsapp' => 'WhatsApp',
                        'maintenance' => 'Maintenance',
                        'manual' => 'Manual',
                        default => ucfirst($state),
                    }),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('source')
                    ->label('Sumber')
                    ->options([
                        'agoda' => 'Agoda',
                        'whatsapp' => 'WhatsApp',
                        'maintenance' => 'Maintenance',
                        'manual' => 'Manual',
                    ]),
                SelectFilter::make('room_id')
                    ->label('Kamar')
                    ->relationship('room', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->label('Buka Blokir'),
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
            'index' => ListBlockedDates::route('/'),
            'create' => CreateBlockedDate::route('/create'),
            'edit' => EditBlockedDate::route('/{record}/edit'),
        ];
    }
}
