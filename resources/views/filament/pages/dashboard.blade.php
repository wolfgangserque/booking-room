<x-filament-panels::page>
    <style>[x-cloak] { display: none !important; }</style>

    <div x-data="{ 
        isOpen: false, 
        selectedMeeting: null,
        openModal(meeting) {
            this.selectedMeeting = meeting;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.isOpen = false;
            document.body.style.overflow = 'auto';
        }
    }">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; padding: 1rem 0;">
            
            @php
                $user = auth()->user();
                $canManage = $user?->booking_access === 'all' || $user?->role === 'admin';
            @endphp

            {{-- Button 1: Create --}}
            @if($canManage)
            <a href="{{ \App\Filament\Pages\CreateBookingWizard::getUrl() }}" 
               style="
                    display: block;
                    text-decoration: none;
                    padding: 3rem 2rem;
                    border-radius: 24px;
                    text-align: center;
                    transition: all 0.3s ease;
                    border: 1px solid rgba(59, 130, 246, 0.3);
                    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.05) 100%);
                    backdrop-filter: blur(16px);
                    -webkit-backdrop-filter: blur(16px);
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
               "
               onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 25px 30px -5px rgba(59, 130, 246, 0.2)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.1)';"
            >
                <div style="font-size: 2.5rem; font-weight: 900; color: #2563eb; letter-spacing: -0.05em; margin-bottom: 0.5rem; text-transform: uppercase;">
                    Create
                </div>
                <div style="height: 4px; width: 60px; background: #3b82f6; margin: 1rem auto; border-radius: 99px; opacity: 0.5;"></div>
                <div style="font-size: 0.875rem; font-weight: 700; color: #1e40af; text-transform: uppercase; letter-spacing: 0.2em; opacity: 0.8;">
                    New Booking Schedule
                </div>
            </a>
            @endif

            {{-- Button 2: Change --}}
            <a href="{{ \App\Filament\Resources\BookingResource::getUrl('index') }}" 
               style="
                    display: block;
                    text-decoration: none;
                    padding: 3rem 2rem;
                    border-radius: 24px;
                    text-align: center;
                    transition: all 0.3s ease;
                    border: 1px solid rgba(245, 158, 11, 0.3);
                    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.05) 100%);
                    backdrop-filter: blur(16px);
                    -webkit-backdrop-filter: blur(16px);
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
               "
               onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 25px 30px -5px rgba(245, 158, 11, 0.2)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.1)';"
            >
                <div style="font-size: 2.5rem; font-weight: 900; color: #d97706; letter-spacing: -0.05em; margin-bottom: 0.5rem; text-transform: uppercase;">
                    {{ $canManage ? 'Change' : 'View' }}
                </div>
                <div style="height: 4px; width: 60px; background: #f59e0b; margin: 1rem auto; border-radius: 99px; opacity: 0.5;"></div>
                <div style="font-size: 0.875rem; font-weight: 700; color: #92400e; text-transform: uppercase; letter-spacing: 0.2em; opacity: 0.8;">
                    {{ $canManage ? 'Update Existing Plan' : 'Check Schedule' }}
                </div>
            </a>

            {{-- Button 3: Delete --}}
            @if($canManage)
            <a href="{{ \App\Filament\Resources\BookingResource::getUrl('index') }}" 
               style="
                    display: block;
                    text-decoration: none;
                    padding: 3rem 2rem;
                    border-radius: 24px;
                    text-align: center;
                    transition: all 0.3s ease;
                    border: 1px solid rgba(239, 68, 68, 0.3);
                    background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.05) 100%);
                    backdrop-filter: blur(16px);
                    -webkit-backdrop-filter: blur(16px);
                    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
               "
               onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 25px 30px -5px rgba(239, 68, 68, 0.2)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.1)';"
            >
                <div style="font-size: 2.5rem; font-weight: 900; color: #dc2626; letter-spacing: -0.05em; margin-bottom: 0.5rem; text-transform: uppercase;">
                    Delete
                </div>
                <div style="height: 4px; width: 60px; background: #ef4444; margin: 1rem auto; border-radius: 99px; opacity: 0.5;"></div>
                <div style="font-size: 0.875rem; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.2em; opacity: 0.8;">
                    Cancel Appointments
                </div>
            </a>
            @endif

        </div>

        <div style="margin-top: 4rem; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 2rem;">
            <div style="font-size: 0.75rem; font-weight: 900; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.4em; margin-bottom: 1.5rem; padding-left: 0.5rem;">
                My Meeting Agenda
            </div>
            
            @php
                $userId = auth()->id();
                $isAdmin = auth()->user()->role === 'admin';

                $myMeetings = \App\Models\Booking::query()
                    ->where(function ($query) use ($userId, $isAdmin) {
                        $query->whereHas('participants', function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        })->where('status', 'approved');

                        $query->orWhere(function ($q) use ($userId) {
                            $q->where('user_id', $userId)
                              ->whereIn('status', ['approved', 'pending']);
                        });

                        if ($isAdmin) {
                            $query->orWhere('status', '!=', 'cancelled');
                        }
                    })
                    ->where('date', '>=', now()->toDateString())
                    ->with(['organizer', 'room.media', 'media', 'participants.user', 'participants.departemen'])
                    ->orderBy('date')
                    ->orderBy('start_time')
                    ->get();
            @endphp

            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                @forelse($myMeetings as $meeting)
                    <div @click="openModal({{ \Illuminate\Support\Js::from($meeting) }})" style="cursor: pointer; background: white; border-radius: 16px; border: 1px solid #f3f4f6; padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.01)'" onmouseout="this.style.transform='scale(1)'">
                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                            <div style="background: #eff6ff; padding: 0.75rem; border-radius: 12px; text-align: center; min-width: 80px;">
                                <div style="font-size: 0.75rem; font-weight: 800; color: #3b82f6; text-transform: uppercase;">{{ \Carbon\Carbon::parse($meeting->date)->format('M') }}</div>
                                <div style="font-size: 1.5rem; font-weight: 900; color: #1e40af;">{{ \Carbon\Carbon::parse($meeting->date)->format('d') }}</div>
                            </div>
                            <div>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <h4 style="font-weight: 800; color: #111827; margin: 0; font-size: 1.125rem;">{{ $meeting->title }}</h4>
                                    @if($meeting->status === 'pending')
                                        <span style="background: #fef3c7; color: #92400e; font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 99px; text-transform: uppercase;">Pending Approval</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem;">
                                    <span>{{ substr($meeting->start_time, 0, 5) }} - {{ substr($meeting->end_time, 0, 5) }}</span>
                                    @if($meeting->room)
                                    <span style="margin: 0 0.5rem; opacity: 0.3;">|</span>
                                    <span>{{ $meeting->room->name }} ({{ strtoupper($meeting->room->location ?? '') }})</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem; font-weight: 600;">
                                    Organizer: <span style="color: #4b5563;">{{ $meeting->organizer?->name ?? 'Unknown' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            @php
                                $hasZoom = $meeting->room?->media?->contains(fn($m) => str_contains(strtolower($m->name), 'zoom')) ?? false;
                            @endphp
                            @if($hasZoom)
                                <a href="https://zoom.us/j/{{ rand(100000000, 999999999) }}" target="_blank" @click.stop
                                   style="background: #2563eb; color: white; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.75rem; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                                    JOIN ZOOM
                                </a>
                            @else
                                <span style="font-size: 0.75rem; font-weight: 700; color: #9ca3af; background: #f9fafb; padding: 0.5rem 1rem; border-radius: 8px; border: 1px dashed #e5e7eb;">
                                    ONSITE
                                </span>
                            @endif
                            <svg style="width: 20px; height: 20px; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                @empty
                    <div style="padding: 3rem; text-align: center; border: 2px dashed #f3f4f6; border-radius: 24px; color: #9ca3af; font-size: 0.875rem; font-weight: 600;">
                        No upcoming meeting agenda found for you.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Modal Detail --}}
        <template x-teleport="body">
            <div x-show="isOpen" 
                 x-cloak
                 style="position: fixed; inset: 0; z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 2rem; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(12px);"
                 @click.self="closeModal()">
                
                <div x-show="isOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-8"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     style="background: white; border-radius: 32px; width: 100%; max-width: 850px; height: auto; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6); position: relative; display: flex; flex-direction: column;">
                    
                    <template x-if="selectedMeeting">
                        <div style="display: flex; flex-direction: column; width: 100%;">
                            {{-- Header / Image Section --}}
                            <div style="position: relative; height: 350px; flex-shrink: 0; background: #e2e8f0; width: 100%;">
                                <img :src="selectedMeeting.room?.image_path ? '/storage/' + selectedMeeting.room.image_path : 'https://placehold.co/1200x600?text=Room+Photo+Not+Available'" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            
                            {{-- Gradient Overlay --}}
                            <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.85) 100%);"></div>
                            
                            {{-- Top Action --}}
                            <div style="position: absolute; top: 1.5rem; right: 1.5rem;">
                                <button @click="closeModal()" style="background: rgba(255,255,255,0.2); color: white; border: none; width: 44px; height: 44px; border-radius: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(12px); transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.transform='scale(1)';" @click.stop>
                                    <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            {{-- Title Info --}}
                            <div style="position: absolute; bottom: 2.5rem; left: 3rem; right: 3rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                                    <span style="background: #3b82f6; color: white; padding: 6px 14px; border-radius: 99px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.4);" x-text="selectedMeeting.room?.type ?? 'ROOM'"></span>
                                    <span style="background: rgba(255,255,255,0.2); backdrop-filter: blur(8px); color: white; padding: 6px 14px; border-radius: 99px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em;" x-text="selectedMeeting.room?.location?.toUpperCase() ?? '-'"></span>
                                </div>
                                <h2 style="color: white; font-size: 2.75rem; font-weight: 950; margin: 0; line-height: 1.05; letter-spacing: -0.03em; text-shadow: 0 4px 12px rgba(0,0,0,0.5);" x-text="selectedMeeting.title"></h2>
                                <div style="display: flex; align-items: center; gap: 1.5rem; margin-top: 1.25rem; color: rgba(255,255,255,0.9); font-size: 1rem; font-weight: 600;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <svg style="width: 20px; height: 20px; color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        <span x-text="selectedMeeting.room?.name ?? 'No Room'"></span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <svg style="width: 20px; height: 20px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        <span x-text="(selectedMeeting.room?.capacity ?? '-') + ' Pax'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Main Body --}}
                        <div style="padding: 3rem; background: #fafafa; flex: 1; width: 100%;">
                            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 4rem;">
                                {{-- Left Column --}}
                                <div style="display: flex; flex-direction: column; gap: 3rem;">
                                    <section>
                                        <h3 style="font-size: 0.8125rem; font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 4px; height: 16px; background: #3b82f6; border-radius: 99px;"></div>
                                            Meeting Overview
                                        </h3>
                                        <div style="color: #334155; line-height: 1.8; font-size: 1.0625rem; font-weight: 500; background: white; padding: 2rem; border-radius: 24px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);" x-text="selectedMeeting.description || 'No description provided for this meeting.'"></div>
                                    </section>

                                    <section>
                                        <h3 style="font-size: 0.8125rem; font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 4px; height: 16px; background: #10b981; border-radius: 99px;"></div>
                                            Facilities &amp; Equipments
                                        </h3>
                                        <div style="display: flex; flex-direction: column; gap: 0.875rem;">
                                            <template x-for="facility in (selectedMeeting.room?.media ?? [])" :key="facility.id">
                                                <div style="display: flex; align-items: center; justify-content: space-between; background: white; padding: 1.25rem 1.5rem; border-radius: 20px; border: 1px solid #f1f5f9; transition: all 0.2s;" onmouseover="this.style.borderColor='#3b82f6'; this.style.transform='translateX(4px)';" onmouseout="this.style.borderColor='#f1f5f9'; this.style.transform='translateX(0)';">
                                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                                        <div style="background: #f1f5f9; padding: 10px; border-radius: 12px; color: #3b82f6;">
                                                            <svg style="width: 22px; height: 22px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                        </div>
                                                        <span style="font-weight: 750; color: #1e293b; font-size: 1rem;" x-text="facility.name"></span>
                                                    </div>
                                                    <span style="background: #f0fdf4; color: #059669; padding: 4px 12px; border-radius: 99px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase;">Active</span>
                                                </div>
                                            </template>
                                            
                                            <template x-if="(selectedMeeting.room?.media?.length ?? 0) === 0">
                                                <div style="color: #94a3b8; font-size: 0.9375rem; font-style: italic; padding: 1.5rem; text-align: center; background: white; border-radius: 20px; border: 1px dashed #e2e8f0;">Standard room configuration.</div>
                                            </template>
                                            
                                            <template x-if="selectedMeeting.media">
                                                <div style="display: flex; align-items: center; justify-content: space-between; background: #eff6ff; padding: 1.25rem 1.5rem; border-radius: 20px; border: 1px solid #dbeafe;">
                                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                                        <div style="background: #dbeafe; padding: 10px; border-radius: 12px; color: #2563eb;">
                                                            <svg style="width: 22px; height: 22px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </div>
                                                        <span style="font-weight: 750; color: #1e40af; font-size: 1rem;">Extra Request</span>
                                                    </div>
                                                    <span style="color: #2563eb; font-weight: 800; font-size: 0.875rem;" x-text="selectedMeeting.media?.name ?? '-'"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </section>
                                </div>

                                {{-- Right Column --}}
                                <div style="display: flex; flex-direction: column; gap: 3rem;">
                                    <div style="background: white; padding: 2rem; border-radius: 28px; border: 1px solid #f1f5f9; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);">
                                        <div style="display: flex; flex-direction: column; gap: 1.75rem;">
                                            <div>
                                                <span style="font-size: 11px; font-weight: 900; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.15em; display: block; margin-bottom: 0.75rem;">Schedule Date</span>
                                                <div style="display: flex; align-items: center; gap: 1rem;">
                                                    <div style="background: #eff6ff; color: #3b82f6; padding: 12px; border-radius: 14px;">
                                                        <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    </div>
                                                    <b style="color: #1e293b; font-size: 1.25rem; letter-spacing: -0.01em;" x-text="new Date(selectedMeeting.date).toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' })"></b>
                                                </div>
                                            </div>
                                            
                                            <div style="height: 1px; background: #f1f5f9;"></div>

                                            <div>
                                                <span style="font-size: 11px; font-weight: 900; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.15em; display: block; margin-bottom: 0.75rem;">Duration</span>
                                                <div style="display: flex; align-items: center; gap: 1rem;">
                                                    <div style="background: #fff1f2; color: #ef4444; padding: 12px; border-radius: 14px;">
                                                        <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </div>
                                                    <b style="color: #1e293b; font-size: 1.25rem; letter-spacing: -0.01em;" x-text="(selectedMeeting.start_time?.substring(0, 5) ?? '--:--') + ' - ' + (selectedMeeting.end_time?.substring(0, 5) ?? '--:--')"></b>
                                                </div>
                                            </div>

                                            <div style="height: 1px; background: #f1f5f9;"></div>

                                            <div>
                                                <span style="font-size: 11px; font-weight: 900; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.15em; display: block; margin-bottom: 0.75rem;">Organizer</span>
                                                <div style="display: flex; align-items: center; gap: 1rem;">
                                                    <div style="width: 48px; height: 48px; border-radius: 16px; background: #f8fafc; border: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: center; font-weight: 900; color: #334155; font-size: 1.125rem;" x-text="selectedMeeting.organizer?.name?.charAt(0) ?? '?'"></div>
                                                    <div style="overflow: hidden;">
                                                        <b style="color: #1e293b; display: block; font-size: 1.0625rem; white-space: nowrap; text-overflow: ellipsis;" x-text="selectedMeeting.organizer?.name ?? 'Unknown'"></b>
                                                        <span style="font-size: 0.75rem; color: #64748b; font-weight: 700;" x-text="selectedMeeting.organizer?.email ?? '-'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <section>
                                        <h3 style="font-size: 0.8125rem; font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 4px; height: 16px; background: #f59e0b; border-radius: 99px;"></div>
                                            Invited Participants (<span x-text="selectedMeeting.participants?.length ?? 0"></span>)
                                        </h3>
                                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                                            <template x-for="p in (selectedMeeting.participants ?? [])" :key="p.id">
                                                <div style="display: flex; align-items: center; gap: 1rem; background: white; padding: 1rem; border-radius: 20px; border: 1px solid #f1f5f9; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 900; color: #64748b; border: 2px solid white; box-shadow: 0 0 0 1px #e2e8f0;" x-text="p.user?.name?.charAt(0) ?? '?'"></div>
                                                    <div>
                                                        <div style="font-size: 0.9375rem; font-weight: 750; color: #1e293b;" x-text="p.user?.name ?? 'Unknown'"></div>
                                                        <div style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;" x-text="p.departemen?.nama ?? '-'"></div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Action --}}
                        <div style="padding: 2rem 3rem; background: white; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 1.25rem; flex-shrink: 0; border-bottom-left-radius: 32px; border-bottom-right-radius: 32px; width: 100%;">
                            <button @click="closeModal()" style="background: #f1f5f9; color: #475569; border: none; padding: 1rem 2.5rem; border-radius: 18px; font-weight: 900; font-size: 0.9375rem; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">Dismiss</button>
                            
                            <template x-if="selectedMeeting.room?.media?.some(m => m.name.toLowerCase().includes('zoom'))">
                                <a :href="'https://zoom.us/j/' + Math.floor(Math.random() * 900000000 + 100000000)" target="_blank" 
                                   style="background: #2563eb; color: white; border: none; padding: 1rem 3rem; border-radius: 18px; font-weight: 900; font-size: 0.9375rem; cursor: pointer; text-decoration: none; box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4); transition: all 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 15px 30px -5px rgba(37, 99, 235, 0.5)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px -5px rgba(37, 99, 235, 0.4)';">Launch Meeting</a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        </template>

        <div style="margin-top: 4rem; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 2rem;">
            <div style="font-size: 0.75rem; font-weight: 900; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.4em; margin-bottom: 1.5rem; padding-left: 0.5rem;">
                System Account
            </div>
            @livewire(\Filament\Widgets\AccountWidget::class)
        </div>
    </div>
</x-filament-panels::page>