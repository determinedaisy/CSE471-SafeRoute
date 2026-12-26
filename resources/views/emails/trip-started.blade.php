<h2>Your SafeRoute Trip Has Started</h2>
<p>Hi {{ $trip->user?->name ?? 'there' }},</p>
<p>Your trip has started and is now being tracked.</p>
<ul>
    <li><strong>From:</strong> {{ $trip->start_location ?? 'Current location' }}</li>
    <li><strong>To:</strong> {{ $trip->destination ?? 'Destination' }}</li>
    <li><strong>Mode:</strong> {{ ucfirst($trip->travel_mode ?? 'walking') }}</li>
    @if($trip->expected_arrival_at)
        <li><strong>Expected Arrival:</strong> {{ $trip->expected_arrival_at->format('M j, Y g:i A') }}</li>
    @endif
</ul>
<p>Stay safe!<br>SafeRoute</p>
