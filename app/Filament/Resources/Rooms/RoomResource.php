<?php

namespace App\Filament\Resources\Rooms;

use App\Filament\Resources\Rooms\Pages\CreateRoom;
use App\Filament\Resources\Rooms\Pages\EditRoom;
use App\Filament\Resources\Rooms\Pages\ListRooms;
use App\Models\Room;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $navigationLabel = 'Kamar & Pondok';

    protected static ?string $modelLabel = 'Kamar';

    protected static ?string $pluralModelLabel = 'Daftar Kamar';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kamar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kamar / Pondok')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(150),

                        TextInput::make('price_per_night')
                            ->label('Harga per Malam')
                            ->prefix('Rp')
                            ->required()
                            ->numeric()
                            ->minValue(0),

                        TextInput::make('max_guests')
                            ->label('Kapasitas Maks. Tamu')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(2),

                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        TagsInput::make('facilities')
                            ->label('Fasilitas')
                            ->placeholder('Ketik fasilitas lalu tekan Enter (mis. Wi-Fi Gratis)')
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Foto Utama & Galeri')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Upload Foto Utama Baru (Opsional)')
                            ->image()
                            ->disk('public')
                            ->directory('rooms')
                            ->formatStateUsing(fn (?string $state) => ($state && str_starts_with($state, 'http')) ? null : $state)
                            ->dehydrated(fn ($state) => filled($state))
                            ->helperText('Kosongkan jika ingin mempertahankan foto utama saat ini.'),

                        Repeater::make('images')
                            ->label('Galeri Foto Tambahan')
                            ->relationship('images')
                            ->schema([
                                TextInput::make('image_path')
                                    ->label('URL / Path Gambar')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->collapsible(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Foto')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Kamar')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('price_per_night')
                    ->label('Harga / Malam')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((int) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('max_guests')
                    ->label('Maks. Tamu')
                    ->suffix(' orang')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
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
            'index' => ListRooms::route('/'),
            'create' => CreateRoom::route('/create'),
            'edit' => EditRoom::route('/{record}/edit'),
        ];
    }
}
