<?php

namespace App\Filament\Resources\Reservations;

use App\Filament\Resources\Reservations\Pages\CreateReservation;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Filament\Resources\Reservations\Pages\ListReservations;
use App\Filament\Resources\Reservations\Pages\ViewReservation;
use App\Filament\Resources\Reservations\Schemas\ReservationForm;
use App\Filament\Resources\Reservations\Schemas\ReservationInfolist;
use App\Filament\Resources\Reservations\Tables\ReservationsTable;
use App\Models\Reservation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;


class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Reservation';

   
    public static function infolist(Schema $schema): Schema
    {
        return ReservationInfolist::configure($schema);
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
            'index' => ListReservations::route('/'),
            'create' => CreateReservation::route('/create'),
            'view' => ViewReservation::route('/{record}'),
            'edit' => EditReservation::route('/{record}/edit'),
        ];
    }

    

    public static function form(Schema $schema): Schema
    {
        return $form->components([
            Forms\Components\Select::make('user_id')->relationship('user', 'name')->required()->label('Client'),
            Forms\Components\Select::make('room_id')->relationship('room', 'name')->required()->label('Chambre'),
            Forms\Components\DatePicker::make('check_in')->required()->label('Date arrivée'),
            Forms\Components\DatePicker::make('check_out')->required()->label('Date départ'),
            Forms\Components\TextInput::make('nights')->numeric()->required()->label('Nuits'),
            Forms\Components\TextInput::make('total_price')->numeric()->required()->label('Prix total'),
            Forms\Components\Select::make('status')
                ->options([
                    'en_attente' => 'En attente',
                    'confirmee' => 'Confirmée',
                    'refusee' => 'Refusée',
                    'annulee' => 'Annulée',
                    'terminee' => 'Terminée',
                ])->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.name')->label('Client')->searchable(),
            Tables\Columns\TextColumn::make('room.name')->label('Chambre')->searchable(),
            Tables\Columns\TextColumn::make('check_in')->date()->label('Arrivée'),
            Tables\Columns\TextColumn::make('check_out')->date()->label('Départ'),
            Tables\Columns\TextColumn::make('nights')->label('Nuits'),
            Tables\Columns\TextColumn::make('total_price')->money('XOF')->label('Prix'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'warning' => 'en_attente',
                    'success' => 'confirmee',
                    'danger' => ['refusee', 'annulee'],
                    'gray' => 'terminee',
                ])
                ->label('Statut'),
        ])->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'en_attente' => 'En attente',
                'confirmee' => 'Confirmée',
                'refusee' => 'Refusée',
                'annulee' => 'Annulée',
                'terminee' => 'Terminée',
            ]),
        ])->actions([
            Tables\Actions\Action::make('confirmer')
                ->label('Confirmer')
                ->icon('heroicon-o-check')
                ->color('success')
                ->visible(fn ($record) => $record->status === 'en_attente')
                ->action(fn ($record) => $record->update(['status' => 'confirmee'])),

            Tables\Actions\Action::make('refuser')
                ->label('Refuser')
                ->icon('heroicon-o-x-mark')
                ->color('danger')
                ->visible(fn ($record) => $record->status === 'en_attente')
                ->action(fn ($record) => $record->update(['status' => 'refusee'])),

            Tables\Actions\Action::make('annuler')
                ->label('Annuler')
                ->icon('heroicon-o-no-symbol')
                ->color('warning')
                ->visible(fn ($record) => in_array($record->status, ['en_attente', 'confirmee']))
                ->requiresConfirmation()
                ->action(fn ($record) => $record->update(['status' => 'annulee'])),

            Tables\Actions\Action::make('terminer')
                ->label('Terminer')
                ->icon('heroicon-o-flag')
                ->color('gray')
                ->visible(fn ($record) => $record->status === 'confirmee')
                ->action(fn ($record) => $record->update(['status' => 'terminee'])),

            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }
}
