<?php

namespace App\Filament\Resources\Reviews;

use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Filament\Resources\Reviews\Pages\EditReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Models\Review;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $navigationLabel = 'Ulasan Tamu';

    protected static ?string $modelLabel = 'Ulasan';

    protected static ?string $pluralModelLabel = 'Ulasan Tamu';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'guest_name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('guest_name')
                    ->label('Nama Tamu')
                    ->required(),
                TextInput::make('rating')
                    ->label('Rating (1-5)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->default(5),
                Textarea::make('comment')
                    ->label('Isi Ulasan')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('source')
                    ->label('Sumber')
                    ->required()
                    ->default('Google Maps'),
                Toggle::make('is_featured')
                    ->label('Tampilkan di Beranda')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('guest_name')
            ->columns([
                TextColumn::make('guest_name')
                    ->label('Nama Tamu')
                    ->searchable(),
                TextColumn::make('rating')
                    ->label('Rating')
                    ->suffix(' / 5')
                    ->sortable(),
                TextColumn::make('source')
                    ->label('Sumber')
                    ->searchable(),
                IconColumn::make('is_featured')
                    ->label('Tampil')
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
            'index' => ListReviews::route('/'),
            'create' => CreateReview::route('/create'),
            'edit' => EditReview::route('/{record}/edit'),
        ];
    }
}
