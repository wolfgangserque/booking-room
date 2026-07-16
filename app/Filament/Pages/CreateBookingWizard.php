<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use App\Models\Departemen;
use App\Models\Media;
use App\Models\Participant;
use App\Models\Room;
use App\Models\User;
use App\Mail\MeetingInvitationMail;
use BackedEnum;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class CreateBookingWizard extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    
    protected string $view = 'filament.pages.create-booking-wizard';
    
    protected static ?string $title = 'Create Meeting Schedule';
    
    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        if (!in_array(auth()->user()?->role, ['admin', 'manajer'])) {
            Notification::make()
                ->title('Access Denied')
                ->body('You do not have permission to create bookings.')
                ->danger()
                ->send();

            $this->redirect(Dashboard::getUrl());
            return;
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // STEP 1: SELECT ROOM
                    Step::make('Select Room')
                        ->icon('heroicon-o-home-modern')
                        ->schema([
                            ToggleButtons::make('room_id')
                                ->label('Available Meeting Rooms')
                                ->options(Room::all()->pluck('name', 'id'))
                                ->icons(fn () => Room::all()->mapWithKeys(fn ($room) => [$room->id => 'heroicon-o-stop']))
                                ->required()
                                ->columns(3)
                                ->reactive()
                                ->afterStateUpdated(fn (Set $set) => $set('date', null)),
                            
                            Placeholder::make('room_details')
                                ->label('Room Information')
                                ->visible(fn (Get $get) => $get('room_id'))
                                ->content(fn (Get $get) => $this->getRoomDetailsHtml($get('room_id'))),
                        ]),

                    // STEP 2: AVAILABILITY & TIME
                    Step::make('Availability & Time')
                        ->icon('heroicon-o-clock')
                        ->schema([
                            Section::make()->schema([
                                DatePicker::make('date')
                                    ->label('Meeting Date')
                                    ->required()
                                    ->native(false)
                                    ->minDate(now())
                                    ->reactive()
                                    ->afterStateUpdated(fn (Set $set) => $set('selected_slots', [])),
                            ])->columns(2),

                            Section::make('Select Time Slots')
                                ->description('Choose consecutive 30-minute intervals for your meeting (09:00 - 17:00)')
                                ->visible(fn (Get $get) => $get('date') && $get('room_id'))
                                ->schema([
                                    ToggleButtons::make('selected_slots')
                                        ->label('')
                                        ->options(fn (Get $get) => $this->getTimeSlots())
                                        ->disableOptionWhen(fn (string $value, Get $get) => $this->isSlotBooked($value, $get('room_id'), $get('date')))
                                        ->multiple()
                                        ->required()
                                        ->columns(4)
                                        ->reactive()
                                        ->afterStateUpdated(function (Set $set, $state) {
                                            if (empty($state)) return;
                                            sort($state);
                                            $set('start_time', $state[0]);
                                            $endTime = Carbon::createFromFormat('H:i', end($state))->addMinutes(30)->format('H:i');
                                            $set('end_time', $endTime);
                                        }),
                                    
                                    Placeholder::make('duration_preview')
                                        ->content(fn (Get $get) => $get('start_time') ? new HtmlString("Selected: <b class='text-primary-600'>{$get('start_time')} - {$get('end_time')}</b>") : ''),
                                ]),
                        ]),

                    // STEP 3: DETAILS & PARTICIPANTS
                    Step::make('Details & Participants')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            Section::make('Meeting Info')->schema([
                                TextInput::make('title')->required(),
                                Textarea::make('description')->rows(3),
                                Select::make('media_ids')
                                    ->label('Additional Media')
                                    ->options(Media::all()->pluck('name', 'id'))
                                    ->multiple()
                                    ->preload()
                                    ->searchable()
                                    ->reactive(),
                                TextInput::make('zoom_link')
                                    ->label('Zoom Link')
                                    ->url()
                                    ->placeholder('https://zoom.us/j/...')
                                    ->helperText('Paste the Zoom meeting link here so participants can join directly.')
                                    ->visible(fn (Get $get) => $this->hasZoomMedia($get('media_ids')))
                                    ->required(fn (Get $get) => $this->hasZoomMedia($get('media_ids')))
                                    ->columnSpanFull(),
                                Textarea::make('note')
                                    ->label('Note')
                                    ->helperText('Use this for any specific or detailed requests for this meeting.')
                                    ->rows(6)
                                    ->columnSpanFull(),
                            ])->columns(1),

                            Section::make('Invited Participants')->schema([
                                Repeater::make('participants')
                                    ->schema([
                                        Select::make('departemen_id')
                                            ->label('Department')
                                            ->options(Departemen::all()->pluck('nama', 'id'))
                                            ->reactive()
                                            ->afterStateUpdated(fn (Set $set) => $set('user_id', null))
                                            ->required(),
                                        Select::make('user_id')
                                            ->label('Person')
                                            ->options(fn (Get $get) => 
                                                $get('departemen_id') 
                                                    ? User::where('departemen_id', $get('departemen_id'))->pluck('name', 'id')
                                                    : []
                                            )
                                            ->searchable()
                                            ->required(),
                                    ])
                                    ->columns(2)
                                    ->itemLabel(fn (array $state): ?string => User::find($state['user_id'] ?? null)?->name ?? 'New Participant'),
                            ]),
                        ]),
                ])
                ->submitAction(new HtmlString('<button type="submit" class="fi-btn fi-btn-size-md relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 fi-color-custom fi-btn-color-primary fi-size-md fi-btn-with-icon bg-primary-600 text-white hover:bg-primary-500 py-2 px-4 rounded-lg">Confirm Booking</button>'))
            ])
            ->statePath('data');
    }

    protected function getRoomDetailsHtml($roomId): HtmlString
    {
        $room = Room::with('media')->find($roomId);
        if (!$room) return new HtmlString('');

        $imagePath = $room->image_path ?: ($room->media->first()?->image_path);
        
        $image = $imagePath 
            ? '<img src="/storage/'.$imagePath.'" class="w-full h-48 object-cover rounded-xl mb-4 shadow-md">' 
            : '<div class="w-full h-48 bg-gray-200 rounded-xl mb-4 flex items-center justify-center text-gray-400 italic">No Photo Available</div>';

        $location = strtoupper($room->location);
        $mediaList = $room->media->count() > 0 
            ? $room->media->pluck('name')->implode(', ') 
            : 'None';

        return new HtmlString("
            <div class='bg-white dark:bg-gray-900 p-4 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm'>
                {$image}
                <div class='grid grid-cols-2 gap-4 text-sm'>
                    <div><span class='text-gray-500 uppercase text-[10px] font-bold block'>Location</span> <b class='text-gray-900 dark:text-white'>{$location}</b></div>
                    <div><span class='text-gray-500 uppercase text-[10px] font-bold block'>Capacity</span> <b class='text-gray-900 dark:text-white'>{$room->capacity} Pax</b></div>
                    <div class='col-span-2'><span class='text-gray-500 uppercase text-[10px] font-bold block'>Facilities</span> <b class='text-gray-900 dark:text-white'>{$mediaList}</b></div>
                    <div><span class='text-gray-500 uppercase text-[10px] font-bold block'>Type</span> <b class='text-gray-900 dark:text-white'>{$room->type}</b></div>
                </div>
            </div>
        ");
    }

    protected function hasZoomMedia(?array $mediaIds): bool
    {
        if (empty($mediaIds)) return false;

        return Media::whereIn('id', $mediaIds)
            ->get()
            ->contains(fn ($m) => str_contains(strtolower($m->name ?? ''), 'zoom'));
    }

    protected function getTimeSlots(): array
    {
        $slots = [];
        $start = Carbon::createFromTime(9, 0);
        $end = Carbon::createFromTime(17, 0);

        while ($start < $end) {
            $slotTime = $start->format('H:i');
            $slots[$slotTime] = $slotTime;
            $start->addMinutes(30);
        }

        return $slots;
    }

    protected function isSlotBooked($slot, $roomId, $date): bool
    {
        if (!$roomId || !$date) return false;

        $slotStart = Carbon::createFromFormat('H:i', $slot);
        $slotEnd = (clone $slotStart)->addMinutes(30);

        return Booking::where('room_id', $roomId)
            ->where('date', $date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($slotStart, $slotEnd) {
                $query->where(function ($q) use ($slotStart, $slotEnd) {
                    $q->where('start_time', '<', $slotEnd->format('H:i:s'))
                      ->where('end_time', '>', $slotStart->format('H:i:s'));
                });
            })
            ->exists();
    }

    public function create(): void
    {
        $this->form->getState(); // Trigger validation
        $data = $this->data;
        $user = Auth::user();

        try {
            $booking = Booking::create([
                'user_id' => $user->id,
                'room_id' => $data['room_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'note' => $data['note'] ?? null,
                'zoom_link' => $data['zoom_link'] ?? null,
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'status' => $user->role === 'admin' ? 'approved' : 'pending',
            ]);

            if (!empty($data['media_ids'])) {
                $booking->media()->sync($data['media_ids']);
            }

            if (isset($data['participants'])) {
                foreach ($data['participants'] as $p) {
                    Participant::create([
                        'booking_id' => $booking->id,
                        'departemen_id' => $p['departemen_id'],
                        'user_id' => $p['user_id'],
                    ]);

                    // Send in-app notification to each participant immediately
                    $targetUser = User::find($p['user_id']);
                    if ($targetUser) {
                        Notification::make()
                            ->title('Meeting Invitation')
                            ->icon('heroicon-o-envelope')
                            ->body("You have been invited to meeting: **{$booking->title}** by " . $user->name)
                            ->actions([
                                \Filament\Actions\Action::make('view')
                                    ->url("/admin/bookings?activeRelationManager=0&record={$booking->id}")
                            ])
                            ->sendToDatabase($targetUser);
                    }
                }
            }

            // Send email invitations immediately if admin (booking is already approved)
            // For manajer, email is sent when admin approves via BookingResource
            if ($user->role === 'admin') {
                MeetingInvitationMail::sendToParticipants($booking);
            } else {
                // Notify admins that a booking needs approval
                $admins = User::where('role', 'admin')->get();
                Notification::make()
                    ->title('Booking Approval Required')
                    ->warning()
                    ->body("**{$user->name}** requested a booking: **{$booking->title}**")
                    ->actions([
                        \Filament\Actions\Action::make('view')
                            ->url("/admin/bookings?activeRelationManager=0&record={$booking->id}")
                    ])
                    ->sendToDatabase($admins);
            }

            Notification::make()->title($user->role === 'admin' ? 'Booking Created' : 'Booking Requested (Pending Approval)')->success()->send();
            $this->redirect(Dashboard::getUrl());

        } catch (\Exception $e) {
            Notification::make()->title('Error')->body($e->getMessage())->danger()->send();
        }
    }
}
