<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages\ManageBookings;
use App\Models\Booking;
use App\Models\Departemen;
use App\Models\Media;
use App\Models\Room;
use App\Models\User;
use App\Mail\MeetingInvitationMail;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Organizer')
                    ->options(User::all()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('room_id')
                    ->label('Room')
                    ->options(Room::all()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('media')
                    ->label('Additional Media')
                    ->relationship('media', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->columnSpanFull(),
                TextInput::make('zoom_link')
                    ->label('Zoom Link')
                    ->url()
                    ->placeholder('https://zoom.us/j/...')
                    ->helperText('Paste the Zoom meeting link here so participants can join directly.')
                    ->visible(fn (Get $get) => static::hasZoomMedia($get('media')))
                    ->required(fn (Get $get) => static::hasZoomMedia($get('media')))
                    ->columnSpanFull(),
                Textarea::make('note')
                    ->label('Note')
                    ->rows(6)
                    ->columnSpanFull(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('start_time')
                    ->required(),
                TimePicker::make('end_time')
                    ->required(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
                
                Repeater::make('participants')
                    ->relationship('participants')
                    ->schema([
                        Select::make('departemen_id')
                            ->label('Department')
                            ->options(Departemen::all()->pluck('nama', 'id'))
                            ->reactive()
                            ->afterStateUpdated(fn (Set $set) => $set('user_id', null))
                            ->required(),
                        Select::make('user_id')
                            ->label('Person')
                            ->options(fn (callable $get) => 
                                $get('departemen_id') 
                                    ? User::where('departemen_id', $get('departemen_id'))->pluck('name', 'id')
                                    : []
                            )
                            ->searchable()
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->itemLabel(fn (array $state): ?string => User::find($state['user_id'] ?? null)?->name ?? 'New Participant'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('organizer.name')
                    ->label('Organizer')
                    ->sortable(),
                TextColumn::make('room.name')
                    ->label('Room')
                    ->sortable(),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                TextColumn::make('start_time'),
                TextColumn::make('end_time'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->hidden(fn (Booking $record) => $record->status !== 'pending' || auth()->user()->role !== 'admin')
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'approved']);

                        // Send in-app notification to each participant
                        $record->loadMissing('participants.user');
                        foreach ($record->participants as $participant) {
                            if ($participant->user) {
                                Notification::make()
                                    ->title('Meeting Confirmed')
                                    ->body("Meeting '{$record->title}' has been approved.")
                                    ->sendToDatabase($participant->user);
                            }
                        }

                        // Send email with Zoom link (if applicable) to all participants
                        MeetingInvitationMail::sendToParticipants($record);

                        Notification::make()->title('Booking Approved')->success()->send();
                    }),
                EditAction::make()
                    ->visible(fn (Booking $record) => auth()->user()->role === 'admin' || (auth()->user()->role === 'manajer' && $record->user_id === auth()->id())),
                DeleteAction::make()
                    ->visible(fn (Booking $record) => auth()->user()->role === 'admin' || (auth()->user()->role === 'manajer' && $record->user_id === auth()->id())),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])->visible(fn () => auth()->user()->role === 'admin'),
            ]);
    }

    protected static function hasZoomMedia(?array $mediaIds): bool
    {
        if (empty($mediaIds)) return false;

        return Media::whereIn('id', $mediaIds)
            ->get()
            ->contains(fn ($m) => str_contains(strtolower($m->name ?? ''), 'zoom'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBookings::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'manajer']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->role === 'admin' || (auth()->user()->role === 'manajer' && $record->user_id === auth()->id());
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->role === 'admin' || (auth()->user()->role === 'manajer' && $record->user_id === auth()->id());
    }
}
