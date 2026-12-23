<h2>Weekly Safety Digest for Your Saved Routes</h2>
<p>Hi {{ $user->name }},</p>
<p>Here are the new verified community reports from the past 7 days near your saved routes:</p>

@foreach($routeDigests as $digest)
    <h3>{{ $digest['route_name'] }}</h3>
    <ul>
        @foreach($digest['reports'] as $report)
            <li>
                <strong>{{ $report->category?->name ?? 'Incident' }}</strong>
                at {{ $report->address ?? 'Nearby location' }}
                (Severity: {{ $report->severity }}/5)
                @if($report->description)
                    — {{ $report->description }}
                @endif
            </li>
        @endforeach
    </ul>
@endforeach

<p><em>Based on community reports, not official crime data.</em></p>
