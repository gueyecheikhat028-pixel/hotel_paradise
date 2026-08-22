<?php

namespace App\Filament\Resources\Rooms;

use App\Filament\Resources\Rooms\Pages\CreateRoom;
use App\Filament\Resources\Rooms\Pages\EditRoom;
use App\Filament\Resources\Rooms\Pages\ListRooms;
use App\Filament\Resources\Rooms\Pages\ViewRoom;
use App\Filament\Resources\Rooms\Schemas\RoomForm;
use App\Filament\Resources\Rooms\Schemas\RoomInfolist;
use App\Filament\Resources\Rooms\Tables\RoomsTable;
use App\Models\Room;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Form;



class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Room';

    public static function form(Schema $schema): Schema
{
    return $form->components([
        Forms\Components\Select::make('room_category_id')
            ->relationship('category', 'name')
            ->required()
            ->label('Catégorie'),
        Forms\Components\TextInput::make('number')->required()->unique(ignoreRecord: true)->label('Numéro'),
        Forms\Components\TextInput::make('name')->required()->maxLength(255)->label('Nom'),
        Forms\Components\Textarea::make('description')->columnSpanFull(),
        Forms\Components\TextInput::make('price')->numeric()->required()->prefix('FCFA')->label('Prix / nuit'),
        Forms\Components\TextInput::make('capacity')->numeric()->required()->label('Nombre de personnes'),
        Forms\Components\FileUpload::make('image')->image()->directory('rooms'),
        Forms\Components\Select::make('status')

            ->options(['disponible' => 'Disponible', 'occupee' => 'Occupée'])
            ->required()
            ->label('Statut'),
        Forms\Components\FileUpload::make('gallery')
        ->label('Galerie d\'images')
        ->image()
        ->multiple()
        ->reorderable()
        ->directory('rooms/gallery')
        ->relationship('images', 'path')
        ->saveRelationshipsUsing(function ($record, $state) {
            // Supprime les anciennes images non conservées
            $record->images()->whereNotIn('path', $state)->delete();

            foreach ($state as $index => $path) {
                $record->images()->updateOrCreate(
                    ['path' => $path],
                    ['order' => $index]
                );
            }
        })
        ->dehydrated(false), // évite un conflit avec le champ 'image' principal
        ]);
}

public static function table(Table $table): Table
{
    return $table->columns([
        Tables\Columns\ImageColumn::make('image'),
        Tables\Columns\TextColumn::make('number')->label('N°')->searchable(),
        Tables\Columns\TextColumn::make('name')->searchable()->label('Nom'),
        Tables\Columns\TextColumn::make('category.name')->label('Catégorie')->sortable(),
        Tables\Columns\TextColumn::make('price')->money('XOF')->label('Prix'),
        Tables\Columns\TextColumn::make('capacity')->label('Capacité'),
        Tables\Columns\BadgeColumn::make('status')
            ->colors(['success' => 'disponible', 'danger' => 'occupee'])
            ->label('Statut'),
    ])->filters([
        Tables\Filters\SelectFilter::make('room_category_id')->relationship('category', 'name')->label('Catégorie'),
        Tables\Filters\SelectFilter::make('status')->options(['disponible' => 'Disponible', 'occupee' => 'Occupée']),
    ])->actions([
        Tables\Actions\EditAction::make(),
        Tables\Actions\DeleteAction::make(),
    ])->bulkActions([
        Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
    ]);
}

    public static function infolist(Schema $schema): Schema
    {
        return RoomInfolist::configure($schema);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRooms::route('/'),
            'create' => CreateRoom::route('/create'),
            'view' => ViewRoom::route('/{record}'),
            'edit' => EditRoom::route('/{record}/edit'),
        ];
    }
}

