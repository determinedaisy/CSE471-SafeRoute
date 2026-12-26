@extends('layouts.app')

@section('title', 'Report Verification | SafeRoute')

@section('content')
<style>
.vf{max-width:860px;margin:0 auto}.vf .box{border:1px solid rgba(128,128,128,.3);border-radius:12px;padding:16px;margin:12px 0;overflow-x:auto}
.vf button{padding:8px 14px;border-radius:8px;border:1px solid #0f766e;background:#0f766e;color:#fff;cursor:pointer;margin:4px 4px 0 0}
.vf button.alt{background:transparent;color:inherit}.vf form{display:inline}.vf table{width:100%;border-collapse:collapse}.vf td,.vf th{text-align:left;padding:6px;border-bottom:1px solid rgba(128,128,128,.2)}
.vf .tag{font-size:12px;border:1px solid currentColor;border-radius:20px;padding:2px 8px}
</style>
<div class="vf">
    <h1>Report Verification</h1>
    <p>Confirm what you know. Points arrive when an admin approves the report. Not confirming never counts against you.</p>
    @if (session('msg'))<div class="box" role="status">{{ session('msg') }}</div>@endif

        <div class="box">
            <strong>{{ $profile->points }}</strong> points &middot; rank {{ $rank ?? 'not ranked yet' }} &middot; {{ $mine->where('decision', 'confirmed')->count() }} confirmations
            <form method="POST" action="{{ route('safety.verification.consent') }}" style="display:block;margin-top:10px">
                @csrf
                <input type="hidden" name="share_location" value="0"><input type="hidden" name="email_requests" value="0">
                <label><input type="checkbox" name="share_location" value="1" @checked($consent->share_location)> Share my location so I can be asked to confirm</label><br>
                <label><input type="checkbox" name="email_requests" value="1" @checked($consent->email_requests)> Also email me requests</label><br>
                <button>Save preferences</button>
            </form>
        </div>
    <h2>Pending reports ({{ $pending->count() }})</h2>
    @forelse ($pending as $r)
        <div class="box">
            <strong>{{ $r->category->name ?? 'Incident' }}</strong> <span class="tag">{{ $r->ready ? 'Community checked, awaiting admin' : 'Awaiting community' }}</span>
            <div>{{ $r->address ?: $r->latitude.', '.$r->longitude }} &middot; {{ $r->incident_at?->format('j M Y, g:i A') }}</div>
            <p>{{ $r->description }}</p>
            <small>{{ $r->confirms }} of {{ $needed }} commuter confirmations &middot; top-five: {{ $r->top ? 'confirmed' : 'not yet' }}</small>
            <div>
                @if ($mine->contains('report_id', $r->id))
                    <small>You already responded.</small>
                @elseif ($isTop || isset($asked[$r->id]))
                    <form method="POST" action="{{ route('safety.verification.respond', $r->id) }}">
                        @csrf
                        <button name="decision" value="confirm">I can confirm</button>
                        <button class="alt" name="decision" value="decline">I cannot confirm</button>
                    </form>
                @else
                    <small>Only people recorded nearby, or top-five reporters, can confirm this one.</small>
                @endif
            </div>
        </div>
    @empty
        <div class="box">No pending reports.</div>
    @endforelse

        <h2>My confirmation history</h2>
        <div class="box"><table><tr><th>Report</th><th>My answer</th><th>Outcome</th><th>Points</th></tr>
            @forelse ($mine as $c)
                <tr><td>#{{ $c->report_id }} {{ $reports[$c->report_id]->category->name ?? '' }}</td><td>{{ ucfirst($c->decision) }}</td>
                    <td>{{ ucfirst($reports[$c->report_id]->status ?? 'removed') }}</td><td>{{ isset($earned[$c->report_id]) ? '+'.$earned[$c->report_id] : '-' }}</td></tr>
            @empty<tr><td colspan="4">You have not responded to any reports yet.</td></tr>@endforelse
        </table></div>
</div>
@endsection

@push('scripts')
@include('safety._ping')
@endpush
