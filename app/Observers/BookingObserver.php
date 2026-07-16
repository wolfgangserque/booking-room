<?php

namespace App\Observers;

use App\Models\Booking;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        $user = Auth::user();
        $userName = $user ? $user->name : 'System';

        $admins = User::where('role', 'admin')->get();

        Notification::make()
            ->title('New Booking Created')
            ->icon('heroicon-o-calendar')
            ->body("**{$userName}** created a new booking: **{$booking->title}**")
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(fn () => "/admin/bookings?activeRelationManager=0&record={$booking->id}"),
            ])
            ->sendToDatabase($admins);
    }

    public function updated(Booking $booking): void
    {
        $user = Auth::user();
        $userName = $user ? $user->name : 'System';

        $admins = User::where('role', 'admin')->get();

        Notification::make()
            ->title('Booking Updated')
            ->icon('heroicon-o-pencil-square')
            ->warning()
            ->body("**{$userName}** updated booking: **{$booking->title}**")
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(fn () => "/admin/bookings?activeRelationManager=0&record={$booking->id}"),
            ])
            ->sendToDatabase($admins);
    }

    public function deleted(Booking $booking): void
    {
        $user = Auth::user();
        $userName = $user ? $user->name : 'System';

        $admins = User::where('role', 'admin')->get();

        Notification::make()
            ->title('Booking Deleted')
            ->icon('heroicon-o-trash')
            ->danger()
            ->body("**{$userName}** deleted booking: **{$booking->title}**")
            ->sendToDatabase($admins);
    }
}
