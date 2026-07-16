<?php

namespace App\Filament\Resources\Rooms;

use App\Filament\Resources\Rooms\Pages\ManageRooms;
use App\Models\Room;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('plant_id')
                    ->relationship('plant', 'nama')
                    ->required(),
                TextInput::make('room_code')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Select::make('type')
                    ->options(['VCR' => 'VCR', 'TR' => 'TR'])
                    ->required(),
                TextInput::make('capacity')
                    ->numeric()
                    ->prefix('Max')
                    ->suffix('People'),
                Select::make('location')
                    ->options([
                        'sby' => 'Surabaya',
                        'krn' => 'Krian',
                        'srg' => 'Serang',
                        'bgr1' => 'Bogor 1',
                        'bgr2' => 'Bogor 2',
                    ]),
                Select::make('media')
                    ->label('Room Media/Facilities')
                    ->multiple()
                    ->relationship('media', 'name')
                    ->searchable()
                    ->preload(),
                FileUpload::make('image_path')
                    ->label('Room Photo')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('rooms')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('room_code')
                    ->searchable(),

                TextColumn::make('plant.nama')
                    ->label('Nama Plant')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('location')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                TextColumn::make('capacity')
                    ->label('Cap.')
                    ->suffix(' Pax')
                    ->sortable(),
                TextColumn::make('media.name')
                    ->label('Facilities')
                    ->badge()
                    ->separator(','),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRooms::route('/'),
        ];
    }
}
