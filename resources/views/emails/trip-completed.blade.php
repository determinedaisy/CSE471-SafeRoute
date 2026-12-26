<h2>Trip Completed Safely</h2>
<p>Hi {{ $trip->user?->name ?? 'there' }},</p>
<p>Your SafeRoute trip has been marked as completed.</p>
<ul>
    <li><strong>From:</strong> {{ $trip->start_location ?? 'Start' }}</li>
    <li><strong>To:</strong> {{ $trip->destination ?? 'Destination' }}</li>
    <li><strong>Status:</strong> {{ ucfirst($trip->status ?? 'completed') }}</li>
    @if($trip->ended_at)
        <li><strong>Completed At:</strong> {{ $trip->ended_at->format('M j, Y g:i A') }}</li>
    @endif
</ul>
<p>Thank you for using SafeRoute!</p>
