<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Invitation</title>
</head>
<body style="margin:0;padding:0;background:#f0f4f8;font-family:'Segoe UI',Arial,sans-serif;color:#334155;">

    <div style="max-width:620px;margin:32px auto;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#1e40af 0%,#3b82f6 100%);padding:36px 40px;text-align:center;">
            <div style="font-size:36px;margin-bottom:8px;"></div>
            <h1 style="color:#fff;font-size:22px;font-weight:800;margin:0 0 4px;">Meeting Invitation</h1>
            <p style="color:rgba(255,255,255,0.75);font-size:13px;margin:0;">You have been invited to a meeting</p>
        </div>

        {{-- Body --}}
        <div style="padding:36px 40px;">

            <p style="font-size:16px;font-weight:600;margin:0 0 6px;">Hello, {{ $recipient?->name ?? 'Team Member' }}!</p>
            <p style="color:#64748b;font-size:14px;margin:0 0 28px;">You have been added as a participant to the following meeting. Please review the details below.</p>

            {{-- Detail Card --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:24px;margin-bottom:24px;">

                <div style="font-size:22px;font-weight:800;color:#1e293b;margin-bottom:20px;line-height:1.3;">
                    {{ $booking->title }}
                </div>

                {{-- Date --}}
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#eff6ff;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📆</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Date</span>
                        <span style="font-size:14px;font-weight:600;color:#1e293b;">{{ \Carbon\Carbon::parse($booking->date)->format('l, d F Y') }}</span>
                    </div>
                </div>

                {{-- Time --}}
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">⏰</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Time</span>
                        <span style="font-size:14px;font-weight:600;color:#1e293b;">{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}</span>
                    </div>
                </div>

                {{-- Room --}}
                @if($booking->room)
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#f0fdf4;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🏢</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Room / Location</span>
                        <span style="font-size:14px;font-weight:600;color:#1e293b;">{{ $booking->room->name }} ({{ strtoupper($booking->room->location ?? '') }})</span>
                    </div>
                </div>
                @endif

                {{-- Organizer --}}
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#fdf4ff;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">👤</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Organizer</span>
                        <span style="font-size:14px;font-weight:600;color:#1e293b;">{{ $booking->organizer?->name ?? 'Unknown' }}</span>
                    </div>
                </div>

                {{-- Additional Media --}}
                @if($booking->media->isNotEmpty())
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#fff7ed;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🎛️</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Additional Media</span>
                        <span style="font-size:14px;font-weight:600;color:#1e293b;">{{ $booking->media->pluck('name')->implode(', ') }}</span>
                    </div>
                </div>
                @endif

                {{-- Description --}}
                @if($booking->description)
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;">
                    <div style="width:36px;height:36px;background:#fafafa;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📝</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Description</span>
                        <span style="font-size:14px;color:#475569;">{{ $booking->description }}</span>
                    </div>
                </div>
                @endif

                {{-- Note --}}
                @if($booking->note)
                <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;">
                    <div style="width:36px;height:36px;background:#fefce8;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🗒️</div>
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:2px;">Note</span>
                        <span style="font-size:14px;color:#475569;white-space:pre-line;">{{ $booking->note }}</span>
                    </div>
                </div>
                @endif

            </div>

            {{-- Zoom Box --}}
            @if($zoomLink)
            <div style="background:linear-gradient(135deg,#1e40af 0%,#2563eb 100%);border-radius:12px;padding:28px;text-align:center;margin-bottom:24px;">
                <div style="font-size:28px;margin-bottom:8px;"></div>
                <h3 style="color:#fff;font-size:15px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;margin:0 0 6px;">This is a Zoom Meeting</h3>
                <p style="color:rgba(255,255,255,0.75);font-size:13px;margin:0 0 20px;">Click the button below to join when it's time</p>
                <a href="{{ $zoomLink }}"
                   style="display:inline-block;background:#ffffff;color:#1e40af;padding:14px 36px;border-radius:8px;font-weight:800;font-size:15px;text-decoration:none;letter-spacing:0.02em;">
                   Masuk ke link Zoom Meeting
                </a>
                <div style="color:rgba(255,255,255,0.5);font-size:11px;margin-top:14px;word-break:break-all;">
                    {{ $zoomLink }}
                </div>
            </div>
            @endif

            <p style="color:#64748b;font-size:13px;line-height:1.7;margin:0;">
                Please be on time and prepared. If you have any questions, contact the organizer directly.
            </p>

        </div>

        {{-- Footer --}}
        <div style="background:#f8fafc;padding:20px 40px;border-top:1px solid #e2e8f0;text-align:center;">
            <p style="font-size:12px;color:#94a3b8;margin:0;">
                &copy; {{ date('Y') }} Book Room System &mdash; Automated message, please do not reply.
            </p>
        </div>

    </div>

</body>
</html>
